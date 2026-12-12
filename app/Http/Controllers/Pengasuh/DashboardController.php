<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan Dashboard Operasional Pengasuh
     */
    public function index(Request $request)
    {
        $today = Carbon::today();

        // 1. Akun pengasuh aktif langsung dari autentikasi
        $currentPengasuh = Auth::user();

        // 2. Dapatkan kelompok yang diampu oleh pengasuh ini
        $kelompok = $currentPengasuh?->kelompoks()->first()
            ?? Kelompok::where('pengasuh_utama_id', $currentPengasuh?->id)->first()
            ?? Anak::where('pengasuh_id', $currentPengasuh?->id)->first()?->kelompok;

        // 3. Dapatkan daftar anak yang menjadi tanggung jawab langsung pengasuh ini (hanya anak yang diploting ke beliau)
        $anakQuery = Anak::with([
            'orangtua',
            'kelompok',
            'kehadiranHariIni',
            'aktivitasHarians' => function ($q) use ($today) {
                $q->whereDate('tanggal', $today)->orderBy('waktu', 'desc');
            },
            'penjemputResmis',
        ])
        ->where('status_aktif', true)
        ->where('pengasuh_id', $currentPengasuh?->id);

        $anakList = $anakQuery->orderBy('nama_lengkap')->get();

        // 5. Kalkulasi Metrik Operasional Hari Ini untuk Anak Binaan
        $anakIds = $anakList->pluck('id')->toArray();
        $totalAnakTanggungJawab = count($anakList);

        // Kehadiran
        $kehadiranHariIni = Kehadiran::whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $today)
            ->get();

        $anakHadir = $kehadiranHariIni->where('status', 'hadir')->count();
        $anakSakitIzin = $kehadiranHariIni->whereIn('status', ['sakit', 'izin'])->count();
        $anakBelumHadir = $totalAnakTanggungJawab - $kehadiranHariIni->count();

        // Aktivitas & Foto Kegiatan hari ini
        $aktivitasHariIni = AktivitasHarian::whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $today)
            ->get();

        $totalAktivitasTercatat = $aktivitasHariIni->count();
        $totalFotoKegiatan = $aktivitasHariIni->filter(function ($item) {
            return !empty($item->foto_url) || !empty($item->foto);
        })->count();

        // 6. Ringkasan per Fitur Sidebar untuk Dashboard Overview
        // Fitur Makan: sesi pagi, siang, sore
        $makanLogs = $aktivitasHariIni->where('kategori', 'makan');
        $makanPagiCount = $makanLogs->filter(fn($a) => stripos(($a->judul ?? '') . ' ' . json_encode($a->detail), 'pagi') !== false)->count();
        $makanSiangCount = $makanLogs->filter(fn($a) => stripos(($a->judul ?? '') . ' ' . json_encode($a->detail), 'siang') !== false)->count();
        $makanSoreCount = $makanLogs->filter(fn($a) => stripos(($a->judul ?? '') . ' ' . json_encode($a->detail), 'sore') !== false)->count();

        // Fitur Tidur: anak yang sudah tidur
        $tidurLogs = $aktivitasHariIni->where('kategori', 'tidur');
        $anakSudahTidurCount = $tidurLogs->pluck('anak_id')->unique()->count();

        // Fitur Kondisi: anak dengan observasi khusus atau suhu demam (>= 37.5)
        $kondisiLogs = $aktivitasHariIni->where('kategori', 'kesehatan');
        $anakPerluPerhatian = $kondisiLogs->filter(function ($item) {
            $suhu = (float)($item->detail['suhu'] ?? 36.5);
            $kondisi = strtolower($item->detail['kondisi'] ?? 'sehat');
            return $suhu >= 37.5 || in_array($kondisi, ['demam', 'batuk', 'kurang sehat', 'rewel']);
        });

        // Fitur Penjemputan
        $anakSudahPulang = $kehadiranHariIni->whereNotNull('jam_pulang')->count();
        $anakBelumPulang = max(0, $anakHadir - $anakSudahPulang);

        // 7. Timeline 5 Aktivitas Terbaru Hari Ini
        $aktivitasTerbaru = AktivitasHarian::with('anak')
            ->whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $today)
            ->orderBy('waktu', 'desc')
            ->take(5)
            ->get();

        // Tambahkan atribut komputasi harian ke tiap anak untuk kemudahan rendering kartu
        $anakList->transform(function ($anak) use ($today) {
            $kehadiran = $anak->kehadiranHariIni;
            $aktivitas = $anak->aktivitasHarians;

            // Aktivitas per kategori
            $makan = $aktivitas->firstWhere('kategori', 'makan');
            $tidur = $aktivitas->firstWhere('kategori', 'tidur');
            $kondisi = $aktivitas->firstWhere('kategori', 'kesehatan');
            $fotoCount = $aktivitas->filter(function ($item) {
                return !empty($item->foto_url) || !empty($item->foto);
            })->count();

            $anak->status_presensi = $kehadiran ? $kehadiran->status : 'belum_hadir';
            $anak->jam_masuk = $kehadiran?->jam_masuk;
            $anak->jam_pulang = $kehadiran?->jam_pulang;
            $anak->dijemput_oleh = $kehadiran?->dijemput_oleh;
            $anak->ringkasan_makan = $makan;
            $anak->ringkasan_tidur = $tidur;
            $anak->ringkasan_kondisi = $kondisi;
            $anak->jumlah_foto = $fotoCount;

            return $anak;
        });

        return view('pengasuh.dashboard', compact(
            'currentPengasuh',
            'kelompok',
            'anakList',
            'totalAnakTanggungJawab',
            'anakHadir',
            'anakSakitIzin',
            'anakBelumHadir',
            'totalAktivitasTercatat',
            'totalFotoKegiatan',
            'anakSudahPulang',
            'anakBelumPulang',
            'makanPagiCount',
            'makanSiangCount',
            'makanSoreCount',
            'makanLogs',
            'anakSudahTidurCount',
            'anakPerluPerhatian',
            'aktivitasTerbaru',
            'today'
        ));
    }
}
