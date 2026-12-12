<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Kehadiran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $currentOrangtua = Auth::user();

        $search = $request->get('search');
        $statusFilter = $request->get('status');

        $anakQuery = Anak::with([
            'kelompok',
            'pengasuh',
            'penjemputResmis' => function ($q) {
                $q->where('status_aktif', true);
            },
        ])
        ->where('status_aktif', true)
        ->where('user_id', $currentOrangtua->id);

        if ($search) {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $allAnaks = $anakQuery->orderBy('nama_lengkap')->get();

        $kehadirans = Kehadiran::with('pengasuh')
            ->whereDate('tanggal', $selectedDate)
            ->whereIn('anak_id', $allAnaks->pluck('id'))
            ->get()
            ->keyBy('anak_id');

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

        $totalAnak = $allAnaks->count();
        $totalHadir = $kehadirans->where('status', 'hadir')->count();
        $totalSakit = $kehadirans->where('status', 'sakit')->count();
        $totalIzin  = $kehadirans->where('status', 'izin')->count();
        $totalAlpa  = $kehadirans->where('status', 'alpa')->count();
        $totalPulang = $kehadirans->whereNotNull('jam_pulang')->count();
        $totalBelumDatang = max(0, $totalAnak - ($totalHadir + $totalSakit + $totalIzin + $totalAlpa));

        if ($statusFilter && $statusFilter !== 'semua') {
            $dataKehadiran = $dataKehadiran->filter(function ($item) use ($statusFilter) {
                if ($statusFilter === 'pulang') {
                    return !empty($item->jam_pulang);
                }
                return $item->status_presensi === $statusFilter;
            });
        }

        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 6;
        $paginatedKehadiran = new \Illuminate\Pagination\LengthAwarePaginator(
            $dataKehadiran->forPage($page, $perPage)->values(),
            $dataKehadiran->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('orangtua.kehadiran.index', compact(
            'currentOrangtua',
            'allAnaks',
            'dataKehadiran',
            'paginatedKehadiran',
            'selectedDate',
            'search',
            'statusFilter',
            'totalAnak',
            'totalHadir',
            'totalSakit',
            'totalIzin',
            'totalAlpa',
            'totalPulang',
            'totalBelumDatang'
        ));
    }
}
