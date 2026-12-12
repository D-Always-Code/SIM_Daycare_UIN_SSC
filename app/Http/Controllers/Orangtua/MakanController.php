<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\MenuMakan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

class MakanController extends Controller
{
    /**
     * Tampilkan pemantauan makan & asupan gizi harian ananda (Perspektif Orang Tua - Read Only).
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $currentOrangtua = Auth::user();

        $search = $request->get('search');
        $sesiFilter = $request->get('sesi', 'semua');
        $anakFilter = $request->get('anak_id');

        // 1. Ambil seluruh ananda aktif milik akun orang tua ini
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

        // 2. Ambil seluruh log makan pada tanggal terpilih
        $allMakanHariIni = AktivitasHarian::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->where('kategori', 'makan')
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'asc')
            ->get();

        // 3. Matriks Pemantauan 3 Sesi Makan per Anak (Pagi, Siang, Sore)
        $anakList->transform(function ($anak) use ($allMakanHariIni) {
            $catatanMakan = $allMakanHariIni->where('anak_id', $anak->id);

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

        // 4. Hitung Metrik Operasional Makan Hari Ini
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

        // 5. Filter Riwayat Feed Log Makan
        $filteredFeed = $allMakanHariIni;
        if ($sesiFilter && $sesiFilter !== 'semua') {
            $filteredFeed = $filteredFeed->filter(function ($item) use ($sesiFilter) {
                $sesi = $item->detail['sesi'] ?? '';
                $judul = strtolower($item->judul);
                if ($sesiFilter === 'pagi') return $sesi === 'pagi' || str_contains($judul, 'pagi') || str_contains($judul, 'sarapan');
                if ($sesiFilter === 'siang') return $sesi === 'siang' || str_contains($judul, 'siang');
                if ($sesiFilter === 'sore') return $sesi === 'sore' || str_contains($judul, 'sore') || str_contains($judul, 'snack');
                return true;
            });
        }
        if ($anakFilter) {
            $filteredFeed = $filteredFeed->where('anak_id', $anakFilter);
        }

        // 6. Paginasi Kartu Anak (Maksimal 2 Kolom ke samping)
        $displayAnak = $anakList;
        if ($anakFilter) {
            $displayAnak = $displayAnak->where('id', $anakFilter)->values();
        }

        $page = Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 6;
        $totalItems = $displayAnak->count();

        $anakListPaginated = new LengthAwarePaginator(
            $displayAnak->forPage($page, $perPage)->values(),
            $totalItems,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $hariIni = MenuMakan::getHariFromCarbon($selectedDate);
        $mingguIni = MenuMakan::getMingguFromCarbon($selectedDate);
        $kelompokIds = $anakList->pluck('kelompok_id')->filter()->unique()->values()->all();
        $menuHariIni = MenuMakan::where('minggu_ke', $mingguIni)
            ->where('hari', $hariIni)
            ->where(function ($q) use ($kelompokIds) {
                $q->whereNull('kelompok_id');
                if (!empty($kelompokIds)) {
                    $q->orWhereIn('kelompok_id', $kelompokIds);
                }
            })
            ->orderByRaw('kelompok_id IS NULL ASC')
            ->latest('id')
            ->get();

        return view('orangtua.makan.index', compact(
            'currentOrangtua',
            'anakList',
            'anakListPaginated',
            'allMakanHariIni',
            'filteredFeed',
            'selectedDate',
            'search',
            'sesiFilter',
            'anakFilter',
            'totalAnak',
            'totalCatatanMakan',
            'makanSiangSelesai',
            'makanSiangHabis',
            'anakPerluPerhatian',
            'persenMakanHabis',
            'menuHariIni'
        ));
    }
}
