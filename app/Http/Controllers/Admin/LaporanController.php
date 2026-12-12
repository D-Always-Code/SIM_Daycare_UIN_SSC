<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\Pendaftaran;
use App\Models\PenjemputResmi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Tampilkan rekapitulasi laporan bulanan/semesteran dan statistik operasional Daycare.
     */
    public function index(Request $request)
    {
        $now = Carbon::now();
        $periode = $request->get('periode', 'bulanan');
        if (!in_array($periode, ['bulanan', 'semester'], true)) {
            $periode = 'bulanan';
        }

        $bulan = str_pad((string) $request->get('bulan', $now->format('m')), 2, '0', STR_PAD_LEFT);
        $semester = $request->get('semester', $now->month >= 7 ? 'gasal' : 'genap');
        if (!in_array($semester, ['gasal', 'genap'], true)) {
            $semester = 'gasal';
        }
        $tahun = (int) $request->get('tahun', $now->format('Y'));
        $kelompokId = $request->get('kelompok_id', 'semua');

        if ($periode === 'semester') {
            if ($semester === 'gasal') {
                $startDate = Carbon::createFromDate($tahun, 7, 1)->startOfDay();
                $endDate = Carbon::createFromDate($tahun, 12, 31)->endOfDay();
                $periodeLabel = "Semester Gasal {$tahun} (Jul – Des {$tahun})";
            } else {
                $startDate = Carbon::createFromDate($tahun, 1, 1)->startOfDay();
                $endDate = Carbon::createFromDate($tahun, 6, 30)->endOfDay();
                $periodeLabel = "Semester Genap {$tahun} (Jan – Jun {$tahun})";
            }
        } else {
            $startDate = Carbon::createFromDate($tahun, (int) $bulan, 1)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();
            $periodeLabel = $startDate->translatedFormat('F Y');
        }

        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        // 1. Rekap Kehadiran & Ketepatan Waktu
        $kehadiranQuery = Kehadiran::whereBetween('tanggal', [$startStr, $endStr]);
        $totalPresensi = (clone $kehadiranQuery)->count();
        $rekapHadir = (clone $kehadiranQuery)->where('status', 'hadir')->count();
        $rekapSakit = (clone $kehadiranQuery)->where('status', 'sakit')->count();
        $rekapIzin  = (clone $kehadiranQuery)->where('status', 'izin')->count();
        $rekapAlpa  = (clone $kehadiranQuery)->where('status', 'alpa')->count();
        $rekapTerlambatJemput = (clone $kehadiranQuery)
            ->where('status', 'hadir')
            ->whereNotNull('jam_pulang')
            ->whereRaw("SUBSTR(jam_pulang, 1, 5) > '18:00'")
            ->count();

        // Data rekap per anak aktif & sudah diterima
        $anaksQuery = Anak::with(['kelompok', 'orangtua'])
            ->sudahDiterima()
            ->where('status_aktif', true);

        if ($kelompokId !== 'semua' && is_numeric($kelompokId)) {
            $anaksQuery->where('kelompok_id', (int) $kelompokId);
        }

        $anaks = $anaksQuery
            ->withCount([
                'kehadirans as hadir_count' => function ($q) use ($startStr, $endStr) {
                    $q->whereBetween('tanggal', [$startStr, $endStr])->where('status', 'hadir');
                },
                'kehadirans as sakit_count' => function ($q) use ($startStr, $endStr) {
                    $q->whereBetween('tanggal', [$startStr, $endStr])->where('status', 'sakit');
                },
                'kehadirans as izin_count' => function ($q) use ($startStr, $endStr) {
                    $q->whereBetween('tanggal', [$startStr, $endStr])->where('status', 'izin');
                },
                'kehadirans as alpa_count' => function ($q) use ($startStr, $endStr) {
                    $q->whereBetween('tanggal', [$startStr, $endStr])->where('status', 'alpa');
                },
                'kehadirans as terlambat_count' => function ($q) use ($startStr, $endStr) {
                    $q->whereBetween('tanggal', [$startStr, $endStr])
                        ->where('status', 'hadir')
                        ->whereNotNull('jam_pulang')
                        ->whereRaw("SUBSTR(jam_pulang, 1, 5) > '18:00'");
                },
            ])
            ->orderBy('nama_lengkap')
            ->get();

        // 2. Rekap Pendaftaran & Okupansi Kelompok
        $pendaftaranQuery = Pendaftaran::whereBetween('tanggal_daftar', [$startStr, $endStr]);
        $pendaftaranTotal = (clone $pendaftaranQuery)->count();
        $pendaftaranDiterima = (clone $pendaftaranQuery)->where('status', 'diterima')->count();
        $pendaftaranMenunggu = (clone $pendaftaranQuery)->where('status', 'menunggu')->count();
        $pendaftaranDitolak = (clone $pendaftaranQuery)->where('status', 'ditolak')->count();

        $kelompoks = Kelompok::with('pengasuhUtama')
            ->withCount(['anaks as anak_aktif_count' => function ($q) {
                $q->sudahDiterima()->where('status_aktif', true);
            }])
            ->orderBy('nama_kelompok')
            ->get();

        // 3. Rekap Aktivitas Pengasuhan
        $aktivitasQuery = AktivitasHarian::whereBetween('tanggal', [$startStr, $endStr]);
        $aktivitasByKategori = (clone $aktivitasQuery)
            ->selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $rekapAktivitas = [
            'total' => (int) $aktivitasByKategori->sum(),
            'aktivitas' => (int) ($aktivitasByKategori['aktivitas'] ?? 0),
            'makan' => (int) ($aktivitasByKategori['makan'] ?? 0),
            'tidur' => (int) ($aktivitasByKategori['tidur'] ?? 0),
            'kesehatan' => (int) ($aktivitasByKategori['kesehatan'] ?? 0),
            'foto' => (clone $aktivitasQuery)->whereNotNull('foto_url')->where('foto_url', '!=', '')->count(),
        ];

        // 4. Ringkasan Penjemput Resmi & Penjemputan
        $penjemputAktifQuery = PenjemputResmi::where('status_aktif', true)
            ->whereHas('anak', fn ($q) => $q->sudahDiterima()->where('status_aktif', true));

        $totalPenjemputAktif = (clone $penjemputAktifQuery)->count();
        $penjemputDenganFoto = (clone $penjemputAktifQuery)
            ->whereNotNull('foto')
            ->where('foto', '!=', '')
            ->count();
        $penjemputTanpaFoto = max(0, $totalPenjemputAktif - $penjemputDenganFoto);

        $totalPulangTercatat = (clone $kehadiranQuery)
            ->where('status', 'hadir')
            ->whereNotNull('jam_pulang')
            ->count();
        $dijemputPenjemputResmi = (clone $kehadiranQuery)
            ->where('status', 'hadir')
            ->whereNotNull('jam_pulang')
            ->whereNotNull('penjemput_resmi_id')
            ->count();
        $dijemputOrangtua = max(0, $totalPulangTercatat - $dijemputPenjemputResmi);

        $rekapPenjemputan = [
            'total_penjemput_aktif' => $totalPenjemputAktif,
            'dengan_foto' => $penjemputDenganFoto,
            'tanpa_foto' => $penjemputTanpaFoto,
            'total_pulang' => $totalPulangTercatat,
            'oleh_orangtua' => $dijemputOrangtua,
            'oleh_penjemput_resmi' => $dijemputPenjemputResmi,
        ];

        $tahunOptions = collect(range(min(2025, $now->year - 1), max(2027, $now->year + 1)))->values();

        return view('admin.laporan.index', compact(
            'periode',
            'bulan',
            'semester',
            'tahun',
            'kelompokId',
            'periodeLabel',
            'startDate',
            'endDate',
            'totalPresensi',
            'rekapHadir',
            'rekapSakit',
            'rekapIzin',
            'rekapAlpa',
            'rekapTerlambatJemput',
            'anaks',
            'pendaftaranTotal',
            'pendaftaranDiterima',
            'pendaftaranMenunggu',
            'pendaftaranDitolak',
            'kelompoks',
            'rekapAktivitas',
            'rekapPenjemputan',
            'tahunOptions'
        ));
    }
}
