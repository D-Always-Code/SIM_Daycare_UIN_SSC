<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    /**
     * Tampilkan rekap presensi kehadiran harian anak daycare.
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $kelompokFilter = $request->get('kelompok_id');
        $statusFilter = $request->get('status');
        $search = $request->get('search') ?? $request->get('q');

        // Ambil semua kelompok untuk dropdown filter
        $kelompoks = Kelompok::orderBy('nama_kelompok')->get();

        // Query anak aktif
        $anakQuery = Anak::with(['kelompok.pengasuhUtama', 'orangtua'])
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

        $allAnaks = $anakQuery->orderBy('nama_lengkap')->get();

        // Ambil record kehadiran pada tanggal yang dipilih
        $kehadirans = Kehadiran::with('pengasuh')
            ->whereDate('tanggal', $selectedDate)
            ->get()
            ->keyBy('anak_id');

        // Gabungkan data anak dengan status kehadirannya
        $dataKehadiran = $allAnaks->map(function ($anak) use ($kehadirans) {
            $record = $kehadirans->get($anak->id);
            $anak->presensi = $record;
            $anak->status_kehadiran = $record ? $record->status : 'belum_dicatat';
            $anak->jam_masuk = $record?->jam_masuk;
            $anak->jam_pulang = $record?->jam_pulang;
            $anak->dijemput_oleh = $record?->dijemput_oleh;
            $anak->catatan_presensi = $record?->catatan;
            return $anak;
        });

        // Filter status jika dipilih
        if ($statusFilter && $statusFilter !== 'semua') {
            $dataKehadiran = $dataKehadiran->filter(function ($item) use ($statusFilter) {
                if ($statusFilter === 'pulang') {
                    return !empty($item->jam_pulang);
                }
                return $item->status_kehadiran === $statusFilter;
            });
        }

        // Hitung statistik presensi pada tanggal terpilih
        $totalAnak = $allAnaks->count();
        $totalHadir = $kehadirans->where('status', 'hadir')->count();
        $totalSakit = $kehadirans->where('status', 'sakit')->count();
        $totalIzin  = $kehadirans->where('status', 'izin')->count();
        $totalAlpa  = $kehadirans->where('status', 'alpa')->count();
        $totalPulang = $kehadirans->whereNotNull('jam_pulang')->count();
        $totalBelum = max(0, $totalAnak - ($totalHadir + $totalSakit + $totalIzin + $totalAlpa));
        $attendanceRate = $totalAnak > 0 ? round(($totalHadir / $totalAnak) * 100, 1) : 0;

        // Paginasi Data Kehadiran untuk Tampilan Card (Maksimal 2 Kolom ke Samping)
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 10;
        $paginatedKehadiran = new \Illuminate\Pagination\LengthAwarePaginator(
            $dataKehadiran->forPage($page, $perPage)->values(),
            $dataKehadiran->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        $dataKehadiran = $paginatedKehadiran;

        // Daftar pengasuh untuk pencatat
        $pengasuhList = User::where('role', 'pengasuh')->orderBy('name')->get();

        return view('admin.kehadiran.index', compact(
            'dataKehadiran',
            'kelompoks',
            'pengasuhList',
            'selectedDate',
            'kelompokFilter',
            'statusFilter',
            'search',
            'totalAnak',
            'totalHadir',
            'totalSakit',
            'totalIzin',
            'totalAlpa',
            'totalPulang',
            'totalBelum',
            'attendanceRate'
        ));
    }

    /**
     * Catat atau perbarui status kehadiran anak.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anak_id'       => 'required|exists:anaks,id',
            'tanggal'       => 'required|date',
            'status'        => 'required|in:hadir,sakit,izin,alpa',
            'jam_masuk'     => 'nullable|string',
            'jam_pulang'    => 'nullable|string',
            'pengasuh_id'   => 'nullable|exists:users,id',
            'dijemput_oleh' => 'nullable|string|max:150',
            'catatan'       => 'nullable|string|max:500',
        ]);

        $pengasuhId = $validated['pengasuh_id'] ?? auth()->id() ?? User::where('role', 'admin')->value('id') ?? 1;

        // Format waktu jika ada
        $jamMasuk = $validated['jam_masuk'] ?? ($validated['status'] === 'hadir' ? Carbon::now()->format('H:i') : null);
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
                'pengasuh_id'   => $pengasuhId,
                'status'        => $validated['status'],
                'jam_masuk'     => $jamMasuk,
                'jam_pulang'    => array_key_exists('jam_pulang', $validated) ? $validated['jam_pulang'] : $kehadiran->jam_pulang,
                'dijemput_oleh' => array_key_exists('dijemput_oleh', $validated) ? $validated['dijemput_oleh'] : $kehadiran->dijemput_oleh,
                'catatan'       => array_key_exists('catatan', $validated) ? $validated['catatan'] : $kehadiran->catatan,
            ]);
        } else {
            $kehadiran = Kehadiran::create([
                'anak_id'       => $validated['anak_id'],
                'tanggal'       => $targetDate,
                'pengasuh_id'   => $pengasuhId,
                'status'        => $validated['status'],
                'jam_masuk'     => $jamMasuk,
                'jam_pulang'    => $validated['jam_pulang'] ?? null,
                'dijemput_oleh' => $validated['dijemput_oleh'] ?? null,
                'catatan'       => $validated['catatan'] ?? null,
            ]);
        }

        $anak = Anak::find($validated['anak_id']);
        return redirect()->back()->with('success', "Presensi {$anak->nama_lengkap} berhasil diperbarui menjadi: " . strtoupper($validated['status']));
    }
}
