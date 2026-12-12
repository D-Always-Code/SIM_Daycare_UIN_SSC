<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\MenuMakan;
use App\Models\Pendaftaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan Dashboard Monitoring Orang Tua / Wali
     */
    public function index(Request $request)
    {
        // 1. Akun orang tua aktif dari autentikasi
        $currentOrangtua = Auth::user();

        // 2. Tanggal yang dipantau (default: Hari Ini)
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        // 3. Dapatkan seluruh anak asuh milik orang tua ini
        $anakList = Anak::with(['kelompok.pengasuhUtama', 'pengasuh', 'penjemputResmis', 'pendaftarans'])
            ->where('user_id', $currentOrangtua?->id)
            ->where('status_aktif', true)
            ->get();

        // 4. Pilih anak aktif yang sedang dipantau
        $selectedAnakId = $request->query('anak_id') ?? session('active_monitoring_anak_id');
        $selectedAnak = $anakList->firstWhere('id', $selectedAnakId) ?? $anakList->first();

        if ($selectedAnak) {
            session(['active_monitoring_anak_id' => $selectedAnak->id]);
        }

        // 5. Data monitoring spesifik untuk anak terpilih pada tanggal yang dipilih
        $kehadiranHariIni = null;
        $allAktivitas = collect();
        $makanList = collect();
        $tidurItem = null;
        $kondisiItem = null;
        $aktivitasEdukasi = collect();
        $dokumentasiFoto = collect();
        $penjemputResmis = collect();
        $latestPendaftaran = null;
        $menuRencanaList = collect();

        if ($selectedAnak) {
            // Presensi Hari Ini
            $kehadiranHariIni = Kehadiran::with('pengasuh')
                ->where('anak_id', $selectedAnak->id)
                ->whereDate('tanggal', $selectedDate)
                ->first();

            // Semua Aktivitas Tercatat Hari Ini
            $allAktivitas = AktivitasHarian::with('pengasuh')
                ->where('anak_id', $selectedAnak->id)
                ->where(function ($q) use ($selectedDate) {
                    $q->whereDate('tanggal', $selectedDate)
                      ->orWhereDate('waktu', $selectedDate);
                })
                ->orderBy('waktu', 'desc')
                ->get();

            // Sesi Makan (Pagi, Siang, Sore)
            $makanList = $allAktivitas->where('kategori', 'makan')->values();

            // Tidur Siang (Ambil data paling relevan/terkini)
            $tidurItem = $allAktivitas->where('kategori', 'tidur')->first();

            // Kondisi Kesehatan (Pemeriksaan suhu & fisik terkini)
            $kondisiItem = $allAktivitas->where('kategori', 'kesehatan')->first();

            // Jurnal Edukasi & Bermain (aktivitas tanpa foto atau dengan deskripsi materi)
            $aktivitasEdukasi = $allAktivitas->filter(function ($item) {
                return $item->kategori === 'aktivitas' && empty($item->foto_url);
            })->values();

            // Galeri Foto Dokumentasi (yang memiliki file foto)
            $dokumentasiFoto = $allAktivitas->filter(function ($item) {
                return !empty($item->foto_url);
            })->values();

            // Penjemput Resmi Terdaftar
            $penjemputResmis = $selectedAnak->penjemputResmis->where('status_aktif', true)->values();

            // Pendaftaran Terakhir
            $latestPendaftaran = $selectedAnak->pendaftarans->sortByDesc('created_at')->first();

            // Menu Makan Terencana Daycare untuk Hari Ini (berdasarkan minggu & hari Senin - Jumat)
            $hariIni = MenuMakan::getHariFromCarbon($selectedDate);
            $mingguIni = MenuMakan::getMingguFromCarbon($selectedDate);
            $menuRencanaList = MenuMakan::with('kelompok')
                ->where('minggu_ke', $mingguIni)
                ->where('hari', $hariIni)
                ->where(function ($q) use ($selectedAnak) {
                    $q->whereNull('kelompok_id');
                    if ($selectedAnak->kelompok_id) {
                        $q->orWhere('kelompok_id', $selectedAnak->kelompok_id);
                    }
                })
                ->orderByRaw('kelompok_id IS NULL ASC')
                ->orderByRaw("CASE sesi WHEN 'pagi' THEN 1 WHEN 'siang' THEN 2 WHEN 'sore' THEN 3 ELSE 4 END")
                ->get()
                ->unique('sesi')
                ->values();
        }

        // Cek pendaftaran pending jika belum ada anak yang aktif
        $pendingPendaftaranCount = 0;
        if (!$selectedAnak && $currentOrangtua) {
            $pendingPendaftaranCount = Pendaftaran::where('user_id', $currentOrangtua->id)
                ->whereIn('status', ['menunggu', 'diverifikasi'])
                ->count();
        }

        return view('orangtua.dashboard', compact(
            'currentOrangtua',
            'anakList',
            'selectedAnak',
            'selectedDate',
            'kehadiranHariIni',
            'allAktivitas',
            'makanList',
            'tidurItem',
            'kondisiItem',
            'aktivitasEdukasi',
            'dokumentasiFoto',
            'penjemputResmis',
            'latestPendaftaran',
            'menuRencanaList',
            'pendingPendaftaranCount'
        ));
    }
}
