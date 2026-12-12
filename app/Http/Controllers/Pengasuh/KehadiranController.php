<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengasuh\CheckinKehadiranRequest;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\Notifikasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KehadiranController extends Controller
{
    /**
     * Tampilkan daftar kehadiran harian anak binaan pengasuh
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        // 1. Pengasuh aktif langsung dari autentikasi
        $currentPengasuh = Auth::user();

        // 2. Kelompok binaan pengasuh ini
        $kelompok = $currentPengasuh?->kelompoks()->first()
            ?? Kelompok::where('pengasuh_utama_id', $currentPengasuh?->id)->first()
            ?? Anak::where('pengasuh_id', $currentPengasuh?->id)->first()?->kelompok;

        // 3. Query anak asuh tanggung jawab pengasuh (hanya anak yang diploting ke beliau)
        $search = $request->get('search');
        $statusFilter = $request->get('status');

        $anakQuery = Anak::with([
            'orangtua',
            'kelompok',
            'penjemputResmis' => function ($q) {
                $q->where('status_aktif', true);
            },
        ])
        ->where('status_aktif', true)
        ->where('pengasuh_id', $currentPengasuh?->id);

        if ($search) {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $allAnaks = $anakQuery->orderBy('nama_lengkap')->get();

        // 4. Ambil presensi pada tanggal terpilih
        $kehadirans = Kehadiran::with('pengasuh')
            ->whereDate('tanggal', $selectedDate)
            ->whereIn('anak_id', $allAnaks->pluck('id'))
            ->get()
            ->keyBy('anak_id');

        // 5. Gabungkan data anak dengan presensi
        $dataKehadiran = $allAnaks->map(function ($anak) use ($kehadirans) {
            $presensi = $kehadirans->get($anak->id);
            $anak->presensi = $presensi;
            $anak->status_presensi = $presensi ? $presensi->status : 'belum_hadir';
            $anak->jam_masuk = $presensi?->jam_masuk;
            $anak->jam_pulang = $presensi?->jam_pulang;
            $anak->dijemput_oleh = $presensi?->dijemput_oleh;
            $anak->catatan_presensi = $presensi?->catatan;
            return $anak;
        });

        // 6. Hitung Metrik Kehadiran Hari Ini
        $totalAnak = $allAnaks->count();
        $totalHadir = $kehadirans->where('status', 'hadir')->count();
        $totalSakit = $kehadirans->where('status', 'sakit')->count();
        $totalIzin  = $kehadirans->where('status', 'izin')->count();
        $totalAlpa  = $kehadirans->where('status', 'alpa')->count();
        $totalPulang = $kehadirans->whereNotNull('jam_pulang')->count();
        $totalBelumDatang = max(0, $totalAnak - ($totalHadir + $totalSakit + $totalIzin + $totalAlpa));
        $kehadiranPersen = $totalAnak > 0 ? round(($totalHadir / $totalAnak) * 100) : 0;

        // 7. Filter status jika diminta
        if ($statusFilter && $statusFilter !== 'semua') {
            $dataKehadiran = $dataKehadiran->filter(function ($item) use ($statusFilter) {
                if ($statusFilter === 'pulang') {
                    return !empty($item->jam_pulang);
                }
                return $item->status_presensi === $statusFilter;
            });
        }

        // 8. Paginasi Data Kehadiran untuk Tampilan Tabel
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 10;
        $totalItems = $dataKehadiran->count();
        $paginatedItems = $dataKehadiran->slice(($page - 1) * $perPage, $perPage)->values();

        $dataKehadiran = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedItems,
            $totalItems,
            $perPage,
            $page,
            [
                'path'  => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        return view('pengasuh.kehadiran.index', compact(
            'currentPengasuh',
            'kelompok',
            'dataKehadiran',
            'selectedDate',
            'search',
            'statusFilter',
            'totalAnak',
            'totalHadir',
            'totalSakit',
            'totalIzin',
            'totalAlpa',
            'totalBelumDatang',
            'totalPulang',
            'kehadiranPersen'
        ));
    }

    /**
     * Check-in Kehadiran Anak (Waktu Datang & Status Terpadu)
     */
    public function checkin(CheckinKehadiranRequest $request)
    {
        $validated = $request->validated();
        $pengasuhId = $request->user()->id;
        $status = $validated['status'] ?? 'hadir';
        $jamMasuk = ($status === 'hadir') ? ($validated['jam_masuk'] ?? Carbon::now()->format('H:i')) : null;
        $targetDate = Carbon::parse($validated['tanggal'])->format('Y-m-d');

        // Cari presensi yang sudah ada (aman SQLite & MySQL tanpa bentrok constraint)
        $kehadiran = Kehadiran::where('anak_id', $validated['anak_id'])
            ->whereDate('tanggal', $targetDate)
            ->first();

        if (!$kehadiran) {
            $kehadiran = Kehadiran::where('anak_id', $validated['anak_id'])
                ->where('tanggal', 'like', "{$targetDate}%")
                ->first();
        }

        $isBaru = !$kehadiran;
        $statusLama = $kehadiran?->status;
        $jamLama = $kehadiran?->jam_masuk ? substr((string) $kehadiran->jam_masuk, 0, 5) : null;

        if ($kehadiran) {
            $updateData = [
                'pengasuh_id' => $pengasuhId,
                'status'      => $status,
                'jam_masuk'   => $jamMasuk,
                'catatan'     => array_key_exists('catatan', $validated) ? $validated['catatan'] : $kehadiran->catatan,
            ];
            if ($status !== 'hadir') {
                $updateData['jam_pulang'] = null;
                $updateData['dijemput_oleh'] = null;
            }
            $kehadiran->update($updateData);
        } else {
            $kehadiran = Kehadiran::create([
                'anak_id'     => $validated['anak_id'],
                'tanggal'     => $targetDate,
                'pengasuh_id' => $pengasuhId,
                'status'      => $status,
                'jam_masuk'   => $jamMasuk,
                'catatan'     => $validated['catatan'] ?? null,
            ]);
        }

        $anak = Anak::find($validated['anak_id']);
        $labelStatus = match($status) {
            'hadir' => "Hadir (Pukul {$jamMasuk} WIB)",
            'sakit' => "Sakit",
            'izin'  => "Izin",
            'alpa'  => "Alpa",
            default => "Presensi",
        };

        if ($anak?->user_id) {
            if ($isBaru) {
                Notifikasi::kirim(
                    $anak->user_id,
                    "Presensi {$anak->nama_lengkap}",
                    "Status kehadiran hari ini dicatat: {$labelStatus}.",
                    'kehadiran',
                    $status === 'hadir' ? 'success' : 'warning',
                    route('orangtua.kehadiran.index')
                );
            } elseif ($statusLama !== $status) {
                Notifikasi::kirim(
                    $anak->user_id,
                    "Perubahan Status Presensi {$anak->nama_lengkap}",
                    "Status kehadiran hari ini diperbarui menjadi: {$labelStatus}.",
                    'kehadiran',
                    $status === 'hadir' ? 'success' : 'warning',
                    route('orangtua.kehadiran.index')
                );
            } elseif ($jamLama !== ($jamMasuk ? substr((string) $jamMasuk, 0, 5) : null)) {
                Notifikasi::perbaruiAtauKirimKoreksi(
                    $anak->user_id,
                    'kehadiran',
                    "Presensi {$anak->nama_lengkap}",
                    "Koreksi Jam Masuk {$anak->nama_lengkap}",
                    "Jam masuk {$anak->nama_lengkap} hari ini dikoreksi menjadi pukul {$jamMasuk} WIB.",
                    'info',
                    route('orangtua.kehadiran.index')
                );
            }
        }

        return redirect()->back()->with('success', "Presensi {$anak->nama_lengkap} berhasil disimpan: {$labelStatus}.");
    }

    /**
     * Check-out Kehadiran Anak (Waktu Pulang & Penjemput)
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'anak_id'       => 'required|exists:anaks,id',
            'tanggal'       => 'required|date',
            'jam_pulang'    => 'required|date_format:H:i|after_or_equal:07:00|before_or_equal:18:00',
            'dijemput_oleh' => 'required|string|max:150',
            'catatan'       => 'nullable|string|max:500',
        ], [
            'jam_pulang.before_or_equal' => 'Batas waktu kepulangan/penjemputan maksimal adalah jam 18:00 WIB (6 sore).',
        ]);

        $pengasuhId = session('active_pengasuh_id') ?? Auth::id() ?? User::where('role', 'pengasuh')->value('id') ?? 1;
        $targetDate = Carbon::parse($validated['tanggal'])->format('Y-m-d');

        if ($absen = Kehadiran::isTidakHadir((int) $validated['anak_id'], $targetDate)) {
            $anak = Anak::find($validated['anak_id']);
            return redirect()->back()->with('error', "Check-out tidak dapat dilakukan karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }

        $kehadiran = Kehadiran::where('anak_id', $validated['anak_id'])
            ->whereDate('tanggal', $targetDate)
            ->first();

        if (!$kehadiran) {
            $kehadiran = Kehadiran::where('anak_id', $validated['anak_id'])
                ->where('tanggal', 'like', "{$targetDate}%")
                ->first();
        }

        $jamPulangLama = $kehadiran?->jam_pulang ? substr((string) $kehadiran->jam_pulang, 0, 5) : null;
        $penjemputLama = $kehadiran?->dijemput_oleh;

        if ($kehadiran) {
            $kehadiran->update([
                'jam_pulang'    => $validated['jam_pulang'],
                'dijemput_oleh' => $validated['dijemput_oleh'],
                'catatan'       => $validated['catatan'] ? ($kehadiran->catatan ? $kehadiran->catatan . ' | ' . $validated['catatan'] : $validated['catatan']) : $kehadiran->catatan,
            ]);
        } else {
            Kehadiran::create([
                'anak_id'       => $validated['anak_id'],
                'tanggal'       => $targetDate,
                'pengasuh_id'   => $pengasuhId,
                'status'        => 'hadir',
                'jam_masuk'     => '07:00',
                'jam_pulang'    => $validated['jam_pulang'],
                'dijemput_oleh' => $validated['dijemput_oleh'],
                'catatan'       => $validated['catatan'] ?? null,
            ]);
        }

        $anak = Anak::find($validated['anak_id']);
        if ($anak?->user_id) {
            $pesanPulang = "{$anak->nama_lengkap} pulang pukul {$validated['jam_pulang']} WIB, dijemput oleh {$validated['dijemput_oleh']}.";
            if (empty($jamPulangLama)) {
                Notifikasi::kirim(
                    $anak->user_id,
                    "Ananda Sudah Dijemput",
                    $pesanPulang,
                    'kehadiran',
                    'info',
                    route('orangtua.kehadiran.index')
                );
            } elseif ($jamPulangLama !== substr((string) $validated['jam_pulang'], 0, 5) || $penjemputLama !== $validated['dijemput_oleh']) {
                Notifikasi::perbaruiAtauKirimKoreksi(
                    $anak->user_id,
                    'kehadiran',
                    "Ananda Sudah Dijemput",
                    "Koreksi Jam Pulang {$anak->nama_lengkap}",
                    $pesanPulang,
                    'info',
                    route('orangtua.kehadiran.index')
                );
            }
        }

        return redirect()->back()->with('success', "Check-out {$anak->nama_lengkap} berhasil dicatat. Dijemput oleh: {$validated['dijemput_oleh']}.");
    }

    /**
     * Update Status Khusus (Sakit / Izin / Alpa)
     */
    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'anak_id' => 'required|exists:anaks,id',
            'tanggal' => 'required|date',
            'status'  => 'required|in:sakit,izin,alpa,hadir',
            'catatan' => 'nullable|string|max:500',
        ]);

        $pengasuhId = session('active_pengasuh_id') ?? Auth::id() ?? User::where('role', 'pengasuh')->value('id') ?? 1;
        $targetDate = Carbon::parse($validated['tanggal'])->format('Y-m-d');

        $kehadiran = Kehadiran::where('anak_id', $validated['anak_id'])
            ->whereDate('tanggal', $targetDate)
            ->first();

        if (!$kehadiran) {
            $kehadiran = Kehadiran::where('anak_id', $validated['anak_id'])
                ->where('tanggal', 'like', "{$targetDate}%")
                ->first();
        }

        if ($kehadiran) {
            $kehadiran->update([
                'pengasuh_id' => $pengasuhId,
                'status'      => $validated['status'],
                'catatan'     => array_key_exists('catatan', $validated) ? $validated['catatan'] : $kehadiran->catatan,
                'jam_masuk'   => $validated['status'] === 'hadir' ? ($kehadiran->jam_masuk ?? Carbon::now()->format('H:i')) : null,
            ]);
        } else {
            Kehadiran::create([
                'anak_id'     => $validated['anak_id'],
                'tanggal'     => $targetDate,
                'pengasuh_id' => $pengasuhId,
                'status'      => $validated['status'],
                'catatan'     => $validated['catatan'] ?? null,
                'jam_masuk'   => $validated['status'] === 'hadir' ? Carbon::now()->format('H:i') : null,
            ]);
        }

        $anak = Anak::find($validated['anak_id']);
        if ($anak?->user_id) {
            $statusUpper = strtoupper($validated['status']);
            Notifikasi::kirim(
                $anak->user_id,
                "Perubahan Status Presensi {$anak->nama_lengkap}",
                "Status kehadiran hari ini diperbarui menjadi {$statusUpper}." . (!empty($validated['catatan']) ? " Catatan: {$validated['catatan']}" : ''),
                'kehadiran',
                $validated['status'] === 'hadir' ? 'success' : 'warning',
                route('orangtua.kehadiran.index')
            );
        }
        return redirect()->back()->with('success', "Status {$anak->nama_lengkap} berhasil diubah menjadi: " . strtoupper($validated['status']));
    }

    /**
     * Check-in Cepat Semua Anak yang Belum Datang (Bulk Check-in)
     */
    public function bulkCheckin(Request $request)
    {
        $validated = $request->validate([
            'tanggal'     => 'required|date',
            'kelompok_id' => 'required|exists:kelompoks,id',
            'jam_masuk'   => 'required|date_format:H:i|after_or_equal:07:00|before_or_equal:18:00',
        ], [
            'jam_masuk.after_or_equal'  => 'Waktu kehadiran dimulai dari jam 07:00 WIB.',
            'jam_masuk.before_or_equal' => 'Waktu kehadiran maksimal hingga jam 18:00 WIB.',
        ]);

        $pengasuhId = session('active_pengasuh_id') ?? Auth::id() ?? User::where('role', 'pengasuh')->value('id') ?? 1;

        // Dapatkan anak-anak di kelompok yang belum punya record kehadiran hari ini
        $anakList = Anak::where('kelompok_id', $validated['kelompok_id'])
            ->where('status_aktif', true)
            ->get();

        $count = 0;
        foreach ($anakList as $anak) {
            $existing = Kehadiran::where('anak_id', $anak->id)
                ->whereDate('tanggal', $validated['tanggal'])
                ->first();

            if (!$existing) {
                Kehadiran::create([
                    'anak_id'     => $anak->id,
                    'tanggal'     => $validated['tanggal'],
                    'pengasuh_id' => $pengasuhId,
                    'status'      => 'hadir',
                    'jam_masuk'   => $validated['jam_masuk'],
                    'catatan'     => 'Check-in serentak rombongan pagi',
                ]);
                if ($anak->user_id) {
                    Notifikasi::kirim(
                        $anak->user_id,
                        "Ananda Sudah Tiba",
                        "{$anak->nama_lengkap} sudah check-in di daycare pukul {$validated['jam_masuk']} WIB.",
                        'kehadiran',
                        'success',
                        route('orangtua.kehadiran.index')
                    );
                }
                $count++;
            }
        }

        return redirect()->back()->with('success', "Berhasil melakukan check-in serentak untuk {$count} anak binaan.");
    }
}
