<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\JadwalPembelajaran;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\MenuMakan;
use App\Models\Pendaftaran;
use App\Models\TopikPembelajaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $hariIni = MenuMakan::getHariFromCarbon($today);

        // 1. Stat Cards
        $totalAnakAktif = Anak::where('status_aktif', true)->count();
        $totalPengasuh  = User::where('role', 'pengasuh')->count();
        $totalOrangtua  = User::where('role', 'orangtua')->count();
        $totalKapasitas = Kelompok::sum('kapasitas');

        $kehadiranHariIni = Kehadiran::whereDate('tanggal', $today)
            ->where('status', 'hadir')
            ->count();
        $pulangHariIni = Kehadiran::whereDate('tanggal', $today)
            ->where('status', 'hadir')
            ->whereNotNull('jam_pulang')
            ->count();
        $sakitIzinHariIni = Kehadiran::whereDate('tanggal', $today)
            ->whereIn('status', ['sakit', 'izin'])
            ->count();
        $belumHadirHariIni = max(0, $totalAnakAktif - ($kehadiranHariIni + $sakitIzinHariIni));

        $pendaftaranMenunggu = Pendaftaran::where('status', 'menunggu')->count();

        // 2. Kondisi Kesehatan Hari Ini
        $kondisiLogs = AktivitasHarian::where('kategori', 'kesehatan')
            ->where(function ($q) use ($today) {
                $q->whereDate('tanggal', $today)
                  ->orWhereDate('waktu', $today);
            })
            ->with('anak')
            ->get();

        $anakPerluDijemputCount = $kondisiLogs->filter(function ($k) {
            return ($k->detail['perlu_dijemput'] ?? false) || in_array(strtolower($k->detail['kondisi'] ?? ''), ['demam', 'perlu dijemput']);
        })->count();

        $anakKurangSehatCount = $kondisiLogs->filter(function ($k) {
            $c = strtolower($k->detail['kondisi'] ?? '');
            return in_array($c, ['kurang sehat', 'demam', 'batuk', 'rewel']);
        })->count();

        $anakSehatCount = max(0, $kehadiranHariIni - $anakKurangSehatCount);

        // 3. Menu Makan Hari Ini (Minggu & Hari aktif)
        $mingguIni = MenuMakan::getMingguFromCarbon($today);
        $menuHariIni = MenuMakan::where('minggu_ke', $mingguIni)
            ->where('hari', $hariIni)
            ->orderByRaw('kelompok_id IS NULL DESC')
            ->orderByRaw("CASE sesi WHEN 'pagi' THEN 1 WHEN 'siang' THEN 2 WHEN 'sore' THEN 3 ELSE 4 END")
            ->get()
            ->unique('sesi')
            ->values();
        $menuPagi = $menuHariIni->firstWhere('sesi', 'pagi');
        $menuSiang = $menuHariIni->firstWhere('sesi', 'siang');
        $menuSore = $menuHariIni->firstWhere('sesi', 'sore');

        // 4. Pembelajaran & Jadwal Hari Ini
        $topikAktif = TopikPembelajaran::where('is_aktif', true)->first();
        $jadwalHariIni = JadwalPembelajaran::where('hari', $hariIni)
            ->with(['kelompok', 'topik'])
            ->orderBy('waktu')
            ->get();

        // 5. Kelompok & Rasio Keterisian
        $kelompoks = Kelompok::with(['pengasuhUtama'])
            ->withCount('anaks')
            ->orderBy('nama_kelompok')
            ->get();

        // 6. Pendaftaran Terbaru (untuk kartu verifikasi cepat)
        $pendaftaranTerbaru = Pendaftaran::with(['orangtua', 'anak'])
            ->latest()
            ->take(5)
            ->get();

        // 7. Aktivitas & Dokumentasi Terbaru Hari Ini
        $aktivitasTerbaru = AktivitasHarian::with(['anak', 'pengasuh'])
            ->where(function ($q) use ($today) {
                $q->whereDate('tanggal', $today)
                  ->orWhereDate('waktu', $today);
            })
            ->latest('waktu')
            ->take(6)
            ->get();

        // 8. Data pendukung untuk Modal Tambah Anak
        $orangtuas = User::where('role', 'orangtua')->orderBy('name')->get();

        // 9. Tabel: semua anak aktif + eager load relasi yang dibutuhkan
        $anakQuery = Anak::with([
            'orangtua',
            'kelompok.pengasuhUtama',
            'pengasuh',
            'kehadiranHariIni',
        ])->where('status_aktif', true);

        if ($request->filled('kelompok_id')) {
            $anakQuery->where('kelompok_id', $request->kelompok_id);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $anakQuery->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nama_panggilan', 'like', "%{$q}%")
                    ->orWhereHas('orangtua', fn($ortuQ) => $ortuQ->where('name', 'like', "%{$q}%"));
            });
        }

        $anaks = $anakQuery->latest()->paginate(10)->withQueryString();

        return view('admin.dashboard', compact(
            'today',
            'hariIni',
            'totalAnakAktif',
            'totalPengasuh',
            'totalOrangtua',
            'totalKapasitas',
            'kehadiranHariIni',
            'pulangHariIni',
            'sakitIzinHariIni',
            'belumHadirHariIni',
            'pendaftaranMenunggu',
            'anakSehatCount',
            'anakKurangSehatCount',
            'anakPerluDijemputCount',
            'menuHariIni',
            'menuPagi',
            'menuSiang',
            'menuSore',
            'topikAktif',
            'jadwalHariIni',
            'kelompoks',
            'pendaftaranTerbaru',
            'aktivitasTerbaru',
            'anaks',
            'orangtuas'
        ));
    }
}
