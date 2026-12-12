<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengasuh\CatatPenjemputanRequest;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\Notifikasi;
use App\Models\PenjemputResmi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class PenjemputanController extends Controller
{
    /**
     * Tampilkan halaman operasional penjemputan anak binaan & verifikasi penjemput resmi.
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

        // 3. Tab aktif: 'operasional' (antrean kepulangan hari ini) atau 'direktori' (verifikasi penjemput resmi)
        $activeTab = $request->get('tab', 'operasional');
        $search = $request->get('search');
        $statusFilter = $request->get('status', 'semua');

        // 4. Query anak tanggung jawab langsung pengasuh (hanya anak yang diploting ke beliau)
        $anakQuery = Anak::with([
            'kelompok',
            'orangtua',
            'penjemputResmis',
        ])
        ->where('status_aktif', true)
        ->where('pengasuh_id', $currentPengasuh?->id);

        if ($search && $activeTab === 'operasional') {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%");
            });
        }

        $allAnaks = $anakQuery->orderBy('nama_lengkap')->get();
        $anakIds = $allAnaks->pluck('id')->toArray();

        // 5. Presensi pada tanggal terpilih
        $kehadirans = Kehadiran::with('pengasuh')
            ->whereDate('tanggal', $selectedDate)
            ->whereIn('anak_id', $anakIds)
            ->get()
            ->keyBy('anak_id');

        // 6b. Ambil kondisi kesehatan terbaru pada tanggal terpilih untuk deteksi status 'perlu_dijemput'
        $kondisiHariIni = AktivitasHarian::whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $selectedDate)
            ->where('kategori', 'kesehatan')
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy('anak_id');

        // 6. Data anak dengan status penjemputan
        $dataPenjemputan = $allAnaks->map(function ($anak) use ($kehadirans, $kondisiHariIni) {
            $presensi = $kehadirans->get($anak->id);
            $anak->presensi = $presensi;
            $anak->status_presensi = $presensi ? $presensi->status : 'belum_hadir';
            $anak->jam_masuk = $presensi?->jam_masuk;
            $anak->jam_pulang = $presensi?->jam_pulang;
            $anak->dijemput_oleh = $presensi?->dijemput_oleh;
            $anak->catatan_presensi = $presensi?->catatan;

            $latestKondisi = $kondisiHariIni->get($anak->id)?->first();
            $kondisiDetail = $latestKondisi ? ($latestKondisi->detail ?? []) : [];
            $isMedisDarurat = ($kondisiDetail['status_penanganan'] ?? '') === 'perlu_dijemput';
            $anak->perlu_dijemput_medis = $isMedisDarurat && empty($anak->jam_pulang);
            $anak->info_kondisi_darurat = $isMedisDarurat
                ? ($kondisiDetail['kondisi'] ?? 'Sakit') . (!empty($kondisiDetail['suhu']) && $kondisiDetail['suhu'] !== '-' ? " ({$kondisiDetail['suhu']})" : '')
                : null;

            // Status penjemputan harian
            if ($anak->status_presensi === 'hadir') {
                if (!empty($anak->jam_pulang)) {
                    $anak->status_penjemputan = 'sudah_dijemput';
                } elseif (!empty($anak->dijemput_oleh)) {
                    $anak->status_penjemputan = 'menunggu';
                } else {
                    $anak->status_penjemputan = 'di_daycare';
                }
            } else {
                $anak->status_penjemputan = 'tidak_hadir';
            }

            return $anak;
        });

        // 7. Hitung metrik harian
        $totalAnak = $allAnaks->count();
        $totalHadir = $dataPenjemputan->where('status_presensi', 'hadir')->count();
        $totalSudahDijemput = $dataPenjemputan->where('status_penjemputan', 'sudah_dijemput')->count();
        $totalMenunggu = $dataPenjemputan->where('status_penjemputan', 'menunggu')->count();
        $totalDiDaycare = $dataPenjemputan->where('status_penjemputan', 'di_daycare')->count();
        $totalTidakHadir = $totalAnak - $totalHadir;

        // 8. Filter status jika diminta di Tab Operasional
        $filteredData = $dataPenjemputan;
        if ($statusFilter && $statusFilter !== 'semua') {
            $filteredData = $dataPenjemputan->filter(function ($item) use ($statusFilter) {
                return $item->status_penjemputan === $statusFilter;
            });
        }

        // Paginasi Tab Operasional dengan LengthAwarePaginator
        $page = (int) $request->get('page', 1);
        $perPage = 10;
        $paginatedData = new LengthAwarePaginator(
            $filteredData->forPage($page, $perPage)->values(),
            $filteredData->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // 9. Data Master Anak & Penjemput Resmi untuk Tab Direktori Verifikasi (Khusus Anak Binaan)
        $direktoriQuery = Anak::with(['kelompok', 'orangtua', 'penjemputResmis'])
            ->where('status_aktif', true)
            ->where('pengasuh_id', $currentPengasuh?->id);

        if ($search && $activeTab === 'direktori') {
            $direktoriQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%")
                  ->orWhereHas('penjemputResmis', function ($p) use ($search) {
                      $p->where('nama_penjemput', 'like', "%{$search}%")
                        ->orWhere('hubungan', 'like', "%{$search}%")
                        ->orWhere('no_telepon', 'like', "%{$search}%");
                  });
            });
        }

        $totalPenjemputTerotorisasi = PenjemputResmi::whereIn('anak_id', $anakIds)->where('status_aktif', true)->count();

        // Paginasi Tab Direktori (Card Per Anak, Apple to Apple dengan Orang Tua)
        $paginatedDirektoriAnak = $direktoriQuery->orderBy('nama_lengkap')
            ->paginate($perPage, ['*'], 'p_page')
            ->appends(array_merge($request->query(), ['tab' => 'direktori']));
        $paginatedPenjemput = $paginatedDirektoriAnak;

        $anakDaruratList = $dataPenjemputan->where('perlu_dijemput_medis', true)->values();

        return view('pengasuh.penjemputan.index', compact(
            'currentPengasuh',
            'kelompok',
            'allAnaks',
            'paginatedData',
            'paginatedPenjemput',
            'paginatedDirektoriAnak',
            'selectedDate',
            'activeTab',
            'search',
            'statusFilter',
            'totalAnak',
            'totalHadir',
            'totalSudahDijemput',
            'totalMenunggu',
            'totalDiDaycare',
            'totalTidakHadir',
            'totalPenjemputTerotorisasi',
            'anakDaruratList'
        ));
    }

    /**
     * Catat / siapkan antrean penjemputan anak:
     * Status pilihan: 'menunggu' (default antrean tunggu kepulangan) ATAU 'sudah_dijemput' (serah terima langsung)
     */
    public function catat(CatatPenjemputanRequest $request)
    {
        $validated = $request->validated();
        $pengasuhId = $request->user()->id;
        $targetDate = Carbon::parse($validated['tanggal'])->format('Y-m-d');

        if ($absen = Kehadiran::isTidakHadir((int) $validated['anak_id'], $targetDate)) {
            $anak = Anak::find($validated['anak_id']);
            return redirect()->back()->with('error', "Penjemputan tidak dapat dicatat karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }

        // Cari data presensi yang sudah ada pada tanggal ini (kompatibel SQLite & MySQL)
        $kehadiran = Kehadiran::where('anak_id', $validated['anak_id'])
            ->whereDate('tanggal', $targetDate)
            ->first();

        if (!$kehadiran) {
            $kehadiran = Kehadiran::where('anak_id', $validated['anak_id'])
                ->where('tanggal', 'like', "{$targetDate}%")
                ->first();
        }

        if (!$kehadiran) {
            $kehadiran = new Kehadiran();
            $kehadiran->anak_id = $validated['anak_id'];
            $kehadiran->tanggal = $targetDate;
            $kehadiran->jam_masuk = '07:00';
        }

        $kehadiran->pengasuh_id = $pengasuhId;
        $kehadiran->status = 'hadir';
        if (empty($kehadiran->jam_masuk)) {
            $kehadiran->jam_masuk = '07:00';
        }

        $kehadiran->dijemput_oleh = $validated['dijemput_oleh'];

        // Tautkan ke ID penjemput resmi jika nama cocok
        $penjemputResmi = PenjemputResmi::where('anak_id', $validated['anak_id'])
            ->where('nama_penjemput', $validated['dijemput_oleh'])
            ->first();
        if ($penjemputResmi) {
            $kehadiran->penjemput_resmi_id = $penjemputResmi->id;
        }

        if ($validated['status_penjemputan'] === 'sudah_dijemput') {
            $kehadiran->jam_pulang = $validated['jam_pulang'] ?? Carbon::now()->format('H:i');
        } else {
            // Status Menunggu: Jam pulang dikosongkan (anak masih di daycare menunggu dijemput)
            $kehadiran->jam_pulang = null;
        }

        if (array_key_exists('catatan', $validated)) {
            $newCatatan = trim($validated['catatan'] ?? '');
            $kehadiran->catatan = $newCatatan !== '' ? $newCatatan : null;
        }
        $kehadiran->save();

        // Update status darurat kondisi anak jika sebelumnya ditandai 'perlu_dijemput'
        if ($validated['status_penjemputan'] === 'sudah_dijemput') {
            $this->sinkronkanStatusKondisi($validated['anak_id'], $validated['tanggal'], $validated['dijemput_oleh'], $kehadiran->jam_pulang);
        }

        $anak = Anak::find($validated['anak_id']);
        if ($validated['status_penjemputan'] === 'sudah_dijemput') {
            if ($anak?->user_id) {
                Notifikasi::kirim(
                    $anak->user_id,
                    "Penjemputan {$anak->nama_lengkap} Dikonfirmasi",
                    "{$anak->nama_lengkap} telah diserahkan kepada {$validated['dijemput_oleh']} pukul {$kehadiran->jam_pulang} WIB.",
                    'penjemputan',
                    'success',
                    route('orangtua.kehadiran.index')
                );
            }
            return redirect()->back()->with('success', "Serah terima anak {$anak->nama_lengkap} kepada {$validated['dijemput_oleh']} berhasil dicatat pukul {$kehadiran->jam_pulang} WIB.");
        } else {
            if ($anak?->user_id) {
                Notifikasi::kirim(
                    $anak->user_id,
                    "Ananda Menunggu Dijemput",
                    "{$anak->nama_lengkap} sudah disiapkan dalam antrean penjemputan oleh {$validated['dijemput_oleh']}.",
                    'penjemputan',
                    'warning',
                    route('orangtua.kehadiran.index')
                );
            }
            return redirect()->back()->with('success', "Anak {$anak->nama_lengkap} berhasil disiapkan dalam antrean: MENUNGGU DIJEMPUT oleh {$validated['dijemput_oleh']}.");
        }
    }

    /**
     * Konfirmasi perubahan status dari 'Menunggu Dijemput' menjadi 'Sudah Dijemput'
     */
    public function konfirmasi(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal'       => 'required|date',
            'jam_pulang'    => 'nullable|date_format:H:i|after_or_equal:07:00|before_or_equal:18:00',
            'dijemput_oleh' => 'nullable|string|max:150',
            'catatan'       => 'nullable|string|max:500',
        ], [
            'jam_pulang.before_or_equal' => 'Batas waktu kepulangan/penjemputan maksimal adalah jam 18:00 WIB (6 sore).',
        ]);

        $pengasuhId = session('active_pengasuh_id') ?? Auth::id() ?? User::where('role', 'pengasuh')->value('id') ?? 1;
        $targetDate = Carbon::parse($validated['tanggal'])->format('Y-m-d');

        if ($absen = Kehadiran::isTidakHadir((int) $id, $targetDate)) {
            $anak = Anak::find($id);
            return redirect()->back()->with('error', "Konfirmasi penjemputan tidak dapat dilakukan karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }

        // Cari data presensi yang sudah ada pada tanggal ini
        $kehadiran = Kehadiran::where('anak_id', $id)
            ->whereDate('tanggal', $targetDate)
            ->first();

        if (!$kehadiran) {
            $kehadiran = Kehadiran::where('anak_id', $id)
                ->where('tanggal', 'like', "{$targetDate}%")
                ->first();
        }

        if (!$kehadiran) {
            $kehadiran = new Kehadiran();
            $kehadiran->anak_id = $id;
            $kehadiran->tanggal = $targetDate;
            $kehadiran->jam_masuk = '07:00';
        }

        $kehadiran->pengasuh_id = $pengasuhId;
        $kehadiran->status = 'hadir';
        if (empty($kehadiran->jam_masuk)) {
            $kehadiran->jam_masuk = '07:00';
        }

        $kehadiran->jam_pulang = $validated['jam_pulang'] ?? Carbon::now()->format('H:i');
        if (!empty($validated['dijemput_oleh'])) {
            $kehadiran->dijemput_oleh = $validated['dijemput_oleh'];
        }

        if (array_key_exists('catatan', $validated)) {
            $newCatatan = trim($validated['catatan'] ?? '');
            $kehadiran->catatan = $newCatatan !== '' ? $newCatatan : null;
        }
        $kehadiran->save();

        // Sinkronkan status darurat kondisi jika ada
        $this->sinkronkanStatusKondisi($id, $validated['tanggal'], $kehadiran->dijemput_oleh, $kehadiran->jam_pulang);

        $anak = Anak::find($id);
        $penjemputStr = $kehadiran->dijemput_oleh ? "kepada {$kehadiran->dijemput_oleh} " : "";
        if ($anak?->user_id) {
            Notifikasi::kirim(
                $anak->user_id,
                "Penjemputan {$anak->nama_lengkap} Dikonfirmasi",
                "{$anak->nama_lengkap} telah dijemput {$penjemputStr}pukul {$kehadiran->jam_pulang} WIB.",
                'penjemputan',
                'success',
                route('orangtua.kehadiran.index')
            );
        }
        return redirect()->back()->with('success', "Status penjemputan {$anak->nama_lengkap} berhasil diubah menjadi SUDAH DIJEMPUT {$penjemputStr}pukul {$kehadiran->jam_pulang} WIB.");
    }

    /**
     * Batalkan status kepulangan anak / antrean penjemputan
     */
    public function batal(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal'         => 'required|date',
            'reset_penjemput' => 'nullable|boolean',
        ]);

        $targetDate = Carbon::parse($validated['tanggal'])->format('Y-m-d');

        $kehadiran = Kehadiran::where('anak_id', $id)
            ->whereDate('tanggal', $targetDate)
            ->first();

        if (!$kehadiran) {
            $kehadiran = Kehadiran::where('anak_id', $id)
                ->where('tanggal', 'like', "{$targetDate}%")
                ->first();
        }

        if ($kehadiran) {
            $kehadiran->jam_pulang = null;
            if ($request->boolean('reset_penjemput')) {
                $kehadiran->dijemput_oleh = null;
                $kehadiran->penjemput_resmi_id = null;
            }
            $kehadiran->save();
        }

        $anak = Anak::find($id);
        $resetPenjemput = $request->boolean('reset_penjemput');
        $pesan = $resetPenjemput
            ? "Antrean penjemputan {$anak->nama_lengkap} berhasil dibatalkan dan status kembali menjadi SEDANG DI DAYCARE."
            : "Status penjemputan {$anak->nama_lengkap} berhasil dikembalikan ke status MENUNGGU DIJEMPUT.";

        if ($anak?->user_id) {
            $pesanNotif = $resetPenjemput
                ? "Status penjemputan {$anak->nama_lengkap} dibatalkan (anulir) oleh pengasuh. Ananda saat ini masih berada di daycare."
                : "Status kepulangan {$anak->nama_lengkap} dianulir oleh pengasuh dan dikembalikan ke antrean Menunggu Dijemput.";

            Notifikasi::kirim(
                $anak->user_id,
                "Status Penjemputan {$anak->nama_lengkap} Dibatalkan",
                $pesanNotif,
                'penjemputan',
                'warning',
                route('orangtua.kehadiran.index')
            );
        }

        return redirect()->back()->with('success', $pesan);
    }

    /**
     * Helper sinkronisasi status kondisi darurat jika ada
     */
    private function sinkronkanStatusKondisi($anakId, $tanggal, $penjemput, $jamPulang)
    {
        $kondisiDarurat = AktivitasHarian::where('anak_id', $anakId)
            ->whereDate('tanggal', $tanggal)
            ->where('kategori', 'kesehatan')
            ->latest()
            ->first();

        if ($kondisiDarurat) {
            $detail = $kondisiDarurat->detail ?? [];
            if (($detail['status_penanganan'] ?? '') === 'perlu_dijemput') {
                $detail['status_penanganan'] = 'sudah_dijemput';
                $detail['tindakan'] = ($detail['tindakan'] ?? '') . ' | Anak telah diserahterimakan kepada ' . $penjemput . ' pukul ' . $jamPulang;
                $kondisiDarurat->detail = $detail;
                $kondisiDarurat->save();
            }
        }
    }
}
