<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\JadwalPembelajaran;
use App\Models\Kehadiran;
use App\Models\TopikPembelajaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

class AktivitasController extends Controller
{
    /**
     * Tampilkan riwayat aktivitas & dokumentasi foto harian anak (Perspektif Orang Tua - Read Only).
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $currentOrangtua = Auth::user();

        $search = $request->get('search');
        $kategoriFilter = $request->get('kategori', 'semua');
        $anakFilter = $request->get('anak_id');

        // 1. Ambil seluruh anak aktif milik orang tua yang sedang login
        $anakQuery = Anak::with(['kelompok', 'pengasuh'])
            ->where('status_aktif', true)
            ->where('user_id', $currentOrangtua->id);

        if ($search) {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%");
            });
        }

        $anakList = $anakQuery->orderBy('nama_lengkap')->get();
        $anakIds = $anakList->pluck('id')->toArray();

        // 2. Ambil semua aktivitas ananda pada tanggal terpilih
        $allAktivitasHariIni = AktivitasHarian::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'asc')
            ->get();

        // 3. Hitung target 2 Foto / Hari per anak
        $anakList->transform(function ($anak) use ($allAktivitasHariIni) {
            $anakAktivitas = $allAktivitasHariIni->where('anak_id', $anak->id);
            $fotoList = $anakAktivitas->whereNotNull('foto_url');

            $anak->foto_count = $fotoList->count();
            $anak->foto_items = $fotoList;

            if ($anak->foto_count >= 2) {
                $anak->status_foto = 'lengkap';
            } elseif ($anak->foto_count == 1) {
                $anak->status_foto = 'kurang';
            } else {
                $anak->status_foto = 'belum';
            }

            return $anak;
        });

        // 4. Pisahkan aktivitas jurnal nyata dari foto dokumentasi bebas
        $realAktivitasHariIni = $allAktivitasHariIni->filter(function ($item) {
            $detail = is_array($item->detail) ? $item->detail : (json_decode($item->detail, true) ?: []);
            $tipe = $detail['tipe'] ?? null;
            $isFotoDokumentasi = in_array($tipe, ['foto_bebas', 'foto_dokumentasi_bebas'])
                || !empty($detail['is_dokumentasi_foto'])
                || $item->judul === 'Dokumentasi Foto';
            return !$isFotoDokumentasi;
        });

        // Gabungkan riwayat kehadiran (Check-in & Pulang) ke dalam timeline aktivitas
        $tidakHadirMap = Kehadiran::tidakHadirMap($anakIds, $selectedDate);
        $kehadiranEvents = Kehadiran::toTimelineEvents($anakIds, $selectedDate);
        $realAktivitasHariIni = $realAktivitasHariIni
            ->concat($kehadiranEvents)
            ->filter(fn ($item) => !isset($tidakHadirMap[$item->anak_id]) || $item->kategori === 'kehadiran')
            ->sortBy(fn ($item) => Carbon::parse($item->waktu)->format('H:i'))
            ->values();

        // Hitung total kegiatan nyata per anak
        $anakList->transform(function ($anak) use ($realAktivitasHariIni) {
            $anak->total_kegiatan = $realAktivitasHariIni->where('anak_id', $anak->id)->count();
            return $anak;
        });

        // 5. Ringkasan Metrik
        $totalAnak = $anakList->count();
        $totalFotoHariIni = $allAktivitasHariIni->whereNotNull('foto_url')->count();
        $anakLengkapFoto = $anakList->where('status_foto', 'lengkap')->count();
        $anakBelumLengkap = max(0, $totalAnak - $anakLengkapFoto);
        $totalLogKegiatan = $realAktivitasHariIni->count();

        // Count per kategori
        $countSemua = $realAktivitasHariIni->count();
        $countKehadiran = $realAktivitasHariIni->where('kategori', 'kehadiran')->count();
        $countAktivitas = $realAktivitasHariIni->where('kategori', 'aktivitas')->count();
        $countMakan = $realAktivitasHariIni->where('kategori', 'makan')->count();
        $countTidur = $realAktivitasHariIni->where('kategori', 'tidur')->count();
        $countKesehatan = $realAktivitasHariIni->where('kategori', 'kesehatan')->count();

        // 6. Filter Kategori Aktivitas untuk Timeline Feed
        $filteredAktivitas = $realAktivitasHariIni;
        if ($kategoriFilter && $kategoriFilter !== 'semua') {
            $filteredAktivitas = $filteredAktivitas->where('kategori', $kategoriFilter);
        }
        if ($anakFilter) {
            $filteredAktivitas = $filteredAktivitas->where('anak_id', $anakFilter);
        }

        // Kelompokkan per anak berdasarkan urutan waktu
        $aktivitasPerAnak = $filteredAktivitas->groupBy('anak_id');

        // 7. Paginasi Kartu Anak (Maksimal 2 Kolom ke samping)
        $displayAnak = $anakList;
        if ($anakFilter) {
            $displayAnak = $displayAnak->where('id', $anakFilter)->values();
        }

        $page = Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 6;
        $totalCards = $displayAnak->count();
        $paginatedAnakCards = new LengthAwarePaginator(
            $displayAnak->forPage($page, $perPage)->values(),
            $totalCards,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $hariIni = JadwalPembelajaran::getHariFromCarbon($selectedDate);
        $kelompokIds = $anakList->pluck('kelompok_id')->filter()->unique()->values()->all();
        $topikAktif = TopikPembelajaran::getAktif();
        $jadwalHariIni = JadwalPembelajaran::with('topik')
            ->where('hari', $hariIni)
            ->where(function ($q) use ($kelompokIds) {
                $q->whereNull('kelompok_id');
                if (!empty($kelompokIds)) {
                    $q->orWhereIn('kelompok_id', $kelompokIds);
                }
            })
            ->orderByRaw('kelompok_id IS NULL ASC')
            ->latest('id')
            ->first();

        return view('orangtua.aktivitas.index', compact(
            'currentOrangtua',
            'selectedDate',
            'search',
            'kategoriFilter',
            'anakFilter',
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
            'topikAktif',
            'jadwalHariIni'
        ));
    }
}
