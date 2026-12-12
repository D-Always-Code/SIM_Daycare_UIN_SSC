<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class AktivitasController extends Controller
{
    /**
     * Tampilkan log aktivitas harian anak — layout card per anak identik dengan pengasuh.
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $kategoriFilter = $request->get('kategori', 'semua');
        $kelompokFilter = $request->get('kelompok_id');
        $anakFilter     = $request->get('anak_id');
        $search         = $request->get('search', '');

        // 1. Semua anak aktif (admin melihat semua, bukan hanya binaan 1 pengasuh)
        $anakQuery = Anak::with(['kelompok'])
            ->where('status_aktif', true);

        if ($kelompokFilter) {
            $anakQuery->where('kelompok_id', $kelompokFilter);
        }

        if ($search) {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%");
            });
        }

        $anakList = $anakQuery->orderBy('nama_lengkap')->get();
        $anakIds  = $anakList->pluck('id')->toArray();

        // 2. Semua aktivitas hari ini (dari seluruh anak di atas, urut waktu)
        $allAktivitasHariIni = AktivitasHarian::with(['anak.kelompok', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'asc')
            ->get();

        // 3. Pisahkan foto bebas dari aktivitas nyata
        $realAktivitas = $allAktivitasHariIni->filter(function ($item) {
            $detail = is_array($item->detail) ? $item->detail : (json_decode($item->detail, true) ?: []);
            $tipe   = $detail['tipe'] ?? null;
            $isFoto = in_array($tipe, ['foto_bebas', 'foto_dokumentasi_bebas'])
                || !empty($detail['is_dokumentasi_foto'])
                || $item->judul === 'Dokumentasi Foto';
            return !$isFoto;
        });

        // Gabungkan riwayat kehadiran ke dalam timeline aktivitas
        $tidakHadirMap   = Kehadiran::tidakHadirMap($anakIds, $selectedDate);
        $kehadiranEvents = Kehadiran::toTimelineEvents($anakIds, $selectedDate);
        $realAktivitas   = $realAktivitas
            ->concat($kehadiranEvents)
            ->filter(fn ($item) => !isset($tidakHadirMap[$item->anak_id]) || $item->kategori === 'kehadiran')
            ->sortBy(fn ($item) => Carbon::parse($item->waktu)->format('H:i'))
            ->values();

        // 4. Hitung per-anak: foto & kegiatan
        $anakList->transform(function ($anak) use ($allAktivitasHariIni, $realAktivitas) {
            $fotoList = $allAktivitasHariIni->where('anak_id', $anak->id)->whereNotNull('foto_url');

            $anak->foto_count  = $fotoList->count();
            $anak->foto_items  = $fotoList;
            $anak->status_foto = match (true) {
                $anak->foto_count >= 2 => 'lengkap',
                $anak->foto_count === 1 => 'kurang',
                default                 => 'belum',
            };
            $anak->total_kegiatan = $realAktivitas->where('anak_id', $anak->id)->count();
            return $anak;
        });

        // 5. Metrik statistik
        $totalAnak          = $anakList->count();
        $totalFotoHariIni   = $allAktivitasHariIni->whereNotNull('foto_url')->count();
        $anakLengkapFoto    = $anakList->where('status_foto', 'lengkap')->count();
        $anakBelumLengkap   = $totalAnak - $anakLengkapFoto;
        $totalLogKegiatan   = $realAktivitas->count();

        // 6. Count per kategori
        $countSemua     = $realAktivitas->count();
        $countKehadiran = $realAktivitas->where('kategori', 'kehadiran')->count();
        $countAktivitas = $realAktivitas->where('kategori', 'aktivitas')->count();
        $countMakan     = $realAktivitas->where('kategori', 'makan')->count();
        $countTidur     = $realAktivitas->where('kategori', 'tidur')->count();
        $countKesehatan = $realAktivitas->where('kategori', 'kesehatan')->count();

        // 7. Filter aktivitas untuk feed card
        $filteredAktivitas = $realAktivitas;
        if ($kategoriFilter && $kategoriFilter !== 'semua') {
            $filteredAktivitas = $filteredAktivitas->where('kategori', $kategoriFilter);
        }
        if ($anakFilter) {
            $filteredAktivitas = $filteredAktivitas->where('anak_id', $anakFilter);
        }

        // Grup per anak
        $aktivitasPerAnak = $filteredAktivitas->groupBy('anak_id');

        // 8. Filter tampil per anak
        $displayAnak = $anakList;
        if ($anakFilter) {
            $displayAnak = $displayAnak->where('id', $anakFilter)->values();
        }

        // 9. Paginasi card anak (6 per halaman)
        $page        = Paginator::resolveCurrentPage('page') ?: 1;
        $perPage     = 6;
        $totalCards  = $displayAnak->count();
        $slicedItems = $displayAnak->slice(($page - 1) * $perPage, $perPage)->values();

        $paginatedAnakCards = new LengthAwarePaginator(
            $slicedItems,
            $totalCards,
            $perPage,
            $page,
            [
                'path'  => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        // Data pendukung modal & filter
        $kelompoks    = Kelompok::orderBy('nama_kelompok')->get();
        $anaks        = Anak::where('status_aktif', true)->orderBy('nama_lengkap')->get();
        $pengasuhList = User::where('role', 'pengasuh')->orderBy('name')->get();

        return view('admin.aktivitas.index', compact(
            'selectedDate',
            'kategoriFilter',
            'kelompokFilter',
            'anakFilter',
            'search',
            'anakList',
            'aktivitasPerAnak',
            'paginatedAnakCards',
            'totalAnak',
            'totalFotoHariIni',
            'anakLengkapFoto',
            'anakBelumLengkap',
            'totalLogKegiatan',
            'countSemua',
            'countKehadiran',
            'countAktivitas',
            'countMakan',
            'countTidur',
            'countKesehatan',
            'kelompoks',
            'anaks',
            'pengasuhList'
        ));
    }

    /**
     * Catat log aktivitas harian baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anak_id'     => 'required|exists:anaks,id',
            'tanggal'     => 'required|date',
            'waktu'       => 'required|string',
            'kategori'    => 'required|in:makan,tidur,aktivitas,kesehatan,lainnya',
            'judul'       => 'required|string|max:150',
            'deskripsi'   => 'required|string|max:1000',
            'pengasuh_id' => 'nullable|exists:users,id',
        ]);

        $pengasuhId = $validated['pengasuh_id']
            ?? auth()->id()
            ?? User::where('role', 'admin')->value('id')
            ?? 1;

        AktivitasHarian::create([
            'anak_id'     => $validated['anak_id'],
            'pengasuh_id' => $pengasuhId,
            'tanggal'     => $validated['tanggal'],
            'waktu'       => $validated['waktu'],
            'kategori'    => $validated['kategori'],
            'judul'       => $validated['judul'],
            'deskripsi'   => $validated['deskripsi'],
        ]);

        $anak = Anak::find($validated['anak_id']);
        return redirect()->back()->with('success', "Aktivitas baru untuk {$anak->nama_lengkap} berhasil dicatat!");
    }

    /**
     * Hapus log aktivitas harian.
     */
    public function destroy($id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $aktivitas->delete();

        return redirect()->back()->with('success', 'Catatan aktivitas harian berhasil dihapus.');
    }
}
