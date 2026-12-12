<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengasuh\StoreMakanRequest;
use App\Http\Requests\Pengasuh\UpdateMakanRequest;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\MenuMakan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MakanController extends Controller
{
    /**
     * Tampilkan pemantauan & pencatatan makan anak binaan pengasuh
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        // 1. Pengasuh aktif langsung dari autentikasi
        $currentPengasuh = Auth::user();

        // 2. Kelompok binaan
        $kelompok = $currentPengasuh?->kelompoks()->first()
            ?? Kelompok::where('pengasuh_utama_id', $currentPengasuh?->id)->first()
            ?? Anak::where('pengasuh_id', $currentPengasuh?->id)->first()?->kelompok;

        // 3. Daftar anak tanggung jawab langsung pengasuh ini (hanya anak yang diploting ke beliau)
        $search = $request->get('search');
        $sesiFilter = $request->get('sesi', 'semua');

        $anakQuery = Anak::with(['kelompok'])
            ->where('status_aktif', true)
            ->where('pengasuh_id', $currentPengasuh?->id);

        if ($search) {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%");
            });
        }

        $anakList = $anakQuery->orderBy('nama_lengkap')->get();
        $anakIds = $anakList->pluck('id')->toArray();

        // 4. Ambil semua log makan pada tanggal terpilih
        $allMakanHariIni = AktivitasHarian::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->where('kategori', 'makan')
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'asc')
            ->get();

        $tidakHadirMap = Kehadiran::tidakHadirMap($anakIds, $selectedDate);

        // 5. Matriks Pemantauan 3 Sesi Makan per Anak (Pagi, Siang, Sore)
        $anakList->transform(function ($anak) use ($allMakanHariIni, $tidakHadirMap) {
            $anak->status_presensi = $tidakHadirMap[$anak->id] ?? 'hadir';
            $catatanMakan = $allMakanHariIni->where('anak_id', $anak->id);

            // Klasifikasikan 3 Sesi Makan
            $anak->makan_pagi = $catatanMakan->first(function ($item) {
                $sesi = $item->detail['sesi'] ?? '';
                $judul = strtolower($item->judul);
                return $sesi === 'pagi' || str_contains($judul, 'pagi') || str_contains($judul, 'snack');
            });

            $anak->makan_siang = $catatanMakan->first(function ($item) {
                $sesi = $item->detail['sesi'] ?? '';
                $judul = strtolower($item->judul);
                return $sesi === 'siang' || str_contains($judul, 'siang');
            });

            $anak->makan_sore = $catatanMakan->first(function ($item) {
                $sesi = $item->detail['sesi'] ?? '';
                $judul = strtolower($item->judul);
                return $sesi === 'sore' || str_contains($judul, 'sore');
            });

            $anak->total_sesi_tercatat = $catatanMakan->count();
            return $anak;
        });

        // 6. Hitung Metrik Operasional Makan Hari Ini
        $totalAnak = $anakList->count();
        $totalCatatanMakan = $allMakanHariIni->count();

        // Status Makan Siang (Sesi Utama)
        $makanSiangSelesai = $anakList->whereNotNull('makan_siang')->count();
        $makanSiangHabis = $anakList->filter(function ($a) {
            return $a->makan_siang && ($a->makan_siang->detail['porsi'] ?? '') === 'Habis';
        })->count();

        // Anak yang makan tidak habis / perlu perhatian
        $anakPerluPerhatian = $anakList->filter(function ($a) {
            $siangPorsi = $a->makan_siang->detail['porsi'] ?? '';
            $pagiPorsi = $a->makan_pagi->detail['porsi'] ?? '';
            return in_array($siangPorsi, ['Tidak Makan', 'Setengah']) || in_array($pagiPorsi, ['Tidak Makan']);
        })->count();

        $persenMakanHabis = $makanSiangSelesai > 0 ? round(($makanSiangHabis / $makanSiangSelesai) * 100) : 0;

        // 7. Ambil Perencanaan Menu Makan dari Admin untuk Hari Ini (Siklus 4 Minggu)
        $hariIni = MenuMakan::getHariFromCarbon($selectedDate);
        $mingguIni = MenuMakan::getMingguFromCarbon($selectedDate);
        $kelompokId = $kelompok?->id;
        $menuHariIni = MenuMakan::where('minggu_ke', $mingguIni)
            ->where('hari', $hariIni)
            ->where(function ($q) use ($kelompokId) {
                $q->whereNull('kelompok_id');
                if ($kelompokId) {
                    $q->orWhere('kelompok_id', $kelompokId);
                }
            })
            ->get();

        $menuPagiAdmin = $menuHariIni->firstWhere('sesi', 'pagi');
        $menuSiangAdmin = $menuHariIni->firstWhere('sesi', 'siang');
        $menuSoreAdmin = $menuHariIni->firstWhere('sesi', 'sore');

        // 8. Paginasi Daftar Anak Binaan (10 anak per halaman)
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 10;
        $totalItems = $anakList->count();
        $paginatedAnak = $anakList->slice(($page - 1) * $perPage, $perPage)->values();

        $anakListPaginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedAnak,
            $totalItems,
            $perPage,
            $page,
            [
                'path'  => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        return view('pengasuh.makan.index', compact(
            'currentPengasuh',
            'kelompok',
            'anakList',
            'anakListPaginated',
            'allMakanHariIni',
            'selectedDate',
            'search',
            'sesiFilter',
            'totalAnak',
            'totalCatatanMakan',
            'makanSiangSelesai',
            'makanSiangHabis',
            'anakPerluPerhatian',
            'persenMakanHabis',
            'menuHariIni',
            'menuPagiAdmin',
            'menuSiangAdmin',
            'menuSoreAdmin'
        ));
    }

    /**
     * Simpan catatan makan anak (Pagi / Siang / Sore)
     */
    public function store(StoreMakanRequest $request)
    {
        $validated = $request->validated();
        if ($absen = Kehadiran::isTidakHadir((int) $validated['anak_id'], $validated['tanggal'])) {
            $anak = Anak::find($validated['anak_id']);
            return redirect()->back()->with('error', "Tidak dapat mencatat makan karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }
        $pengasuhId = $request->user()->id;

        $sesiLabel = match($validated['sesi']) {
            'pagi' => 'Snack Pagi (09:00)',
            'siang' => 'Makan Siang (11:30)',
            'sore' => 'Snack Sore (14:30)',
            default => 'Makan',
        };

        $judul = "{$sesiLabel} ({$validated['porsi']})";
        $deskripsi = "Menu: {$validated['menu']}. Porsi: {$validated['porsi']}." . 
                     ($validated['mandiri'] ? " [Makan Mandiri]" : " [Disuapi Pengasuh]") .
                     (!empty($validated['catatan']) ? " — Catatan: {$validated['catatan']}" : "");

        AktivitasHarian::create([
            'anak_id'     => $validated['anak_id'],
            'pengasuh_id' => $pengasuhId,
            'tanggal'     => $validated['tanggal'],
            'waktu'       => $validated['waktu'],
            'kategori'    => 'makan',
            'judul'       => $judul,
            'deskripsi'   => $deskripsi,
            'detail'      => [
                'sesi'    => $validated['sesi'],
                'porsi'   => $validated['porsi'],
                'menu'    => $validated['menu'],
                'mandiri' => (bool)$validated['mandiri'],
                'catatan' => $validated['catatan'] ?? null,
            ],
        ]);

        $anak = Anak::find($validated['anak_id']);
        return redirect()->back()->with('success', "Catatan {$sesiLabel} untuk {$anak->nama_lengkap} berhasil disimpan (Status: {$validated['porsi']}).");
    }

    /**
     * Perbarui catatan makan anak
     */
    public function update(UpdateMakanRequest $request, $id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $validated = $request->validated();

        $sesiLabel = match($validated['sesi']) {
            'pagi' => 'Snack Pagi (09:00)',
            'siang' => 'Makan Siang (11:30)',
            'sore' => 'Snack Sore (14:30)',
            default => 'Makan',
        };

        $judul = "{$sesiLabel} ({$validated['porsi']})";
        $deskripsi = "Menu: {$validated['menu']}. Porsi: {$validated['porsi']}." . 
                     (!empty($validated['mandiri']) ? " [Makan Mandiri]" : " [Disuapi Pengasuh]") .
                     (!empty($validated['catatan']) ? " — Catatan: {$validated['catatan']}" : "");

        $detail = $aktivitas->detail ?? [];
        $detail['sesi'] = $validated['sesi'];
        $detail['porsi'] = $validated['porsi'];
        $detail['menu'] = $validated['menu'];
        $detail['mandiri'] = (bool)($validated['mandiri'] ?? false);
        $detail['catatan'] = $validated['catatan'] ?? null;

        $aktivitas->update([
            'waktu'     => $validated['waktu'],
            'judul'     => $judul,
            'deskripsi' => $deskripsi,
            'detail'    => $detail,
        ]);

        return redirect()->back()->with('success', "Catatan {$sesiLabel} berhasil diperbarui.");
    }

    /**
     * Terapkan pencatatan makan serentak ke banyak anak binaan sekaligus (Batch Action)
     */
    public function storeBatch(Request $request)
    {
        $validated = $request->validate([
            'tanggal'   => 'required|date',
            'sesi'      => 'required|in:pagi,siang,sore',
            'anak_ids'  => 'required|array|min:1',
            'anak_ids.*'=> 'exists:anaks,id',
            'menu'      => 'required|string|max:255',
            'porsi'     => 'required|in:Habis,Setengah,Tidak Makan',
            'mandiri'   => 'nullable|boolean',
            'catatan'   => 'nullable|string|max:500',
        ]);

        $pengasuhId = $request->user()->id;
        $waktu = match($validated['sesi']) {
            'pagi' => '09:00',
            'siang' => '11:30',
            'sore' => '14:30',
            default => now()->format('H:i'),
        };

        $sesiLabel = match($validated['sesi']) {
            'pagi' => 'Snack Pagi (09:00)',
            'siang' => 'Makan Siang (11:30)',
            'sore' => 'Snack Sore (14:30)',
            default => 'Makan',
        };

        $mandiri = (bool)($validated['mandiri'] ?? false);
        $catatan = $validated['catatan'] ?? null;
        $tidakHadirMap = Kehadiran::tidakHadirMap($validated['anak_ids'], $validated['tanggal']);
        $countSuccess = 0;

        foreach ($validated['anak_ids'] as $anakId) {
            if (isset($tidakHadirMap[$anakId])) {
                continue;
            }
            $judul = "{$sesiLabel} ({$validated['porsi']})";
            $deskripsi = "Menu: {$validated['menu']}. Porsi: {$validated['porsi']}." . 
                         ($mandiri ? " [Makan Mandiri]" : " [Disuapi Pengasuh]") .
                         (!empty($catatan) ? " — Catatan: {$catatan}" : "");

            // Cek apakah anak ini sudah memiliki catatan untuk sesi ini di tanggal terpilih
            $existing = AktivitasHarian::where('anak_id', $anakId)
                ->where('kategori', 'makan')
                ->whereDate('tanggal', $validated['tanggal'])
                ->get()
                ->first(function ($item) use ($validated) {
                    $itemSesi = $item->detail['sesi'] ?? '';
                    $judul = strtolower($item->judul);
                    return $itemSesi === $validated['sesi'] || str_contains($judul, $validated['sesi']);
                });

            if ($existing) {
                // Perbarui jika sudah ada
                $detail = $existing->detail ?? [];
                $detail['sesi'] = $validated['sesi'];
                $detail['porsi'] = $validated['porsi'];
                $detail['menu'] = $validated['menu'];
                $detail['mandiri'] = $mandiri;
                $detail['catatan'] = $catatan;

                $existing->update([
                    'waktu'     => $waktu,
                    'judul'     => $judul,
                    'deskripsi' => $deskripsi,
                    'detail'    => $detail,
                ]);
            } else {
                // Buat baru jika belum ada
                AktivitasHarian::create([
                    'anak_id'     => $anakId,
                    'pengasuh_id' => $pengasuhId,
                    'tanggal'     => $validated['tanggal'],
                    'waktu'       => $waktu,
                    'kategori'    => 'makan',
                    'judul'       => $judul,
                    'deskripsi'   => $deskripsi,
                    'detail'      => [
                        'sesi'    => $validated['sesi'],
                        'porsi'   => $validated['porsi'],
                        'menu'    => $validated['menu'],
                        'mandiri' => $mandiri,
                        'catatan' => $catatan,
                    ],
                ]);
            }
            $countSuccess++;
        }

        return redirect()->back()->with('success', "Berhasil menerapkan {$sesiLabel} (\"{$validated['menu']}\") serentak untuk {$countSuccess} anak binaan (Porsi: {$validated['porsi']}).");
    }

    /**
     * Hapus catatan makan
     */
    public function destroy($id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $aktivitas->delete();

        return redirect()->back()->with('success', 'Catatan makan berhasil dihapus.');
    }
}
