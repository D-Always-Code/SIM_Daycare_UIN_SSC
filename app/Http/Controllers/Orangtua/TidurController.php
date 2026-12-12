<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

class TidurController extends Controller
{
    /**
     * Tampilkan pemantauan tidur siang ananda (Perspektif Orang Tua - Read Only).
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $currentOrangtua = Auth::user();

        $search = $request->get('search');
        $statusFilter = $request->get('status', 'semua');
        $anakFilter = $request->get('anak_id');

        // 1. Ambil seluruh ananda aktif milik orang tua yang login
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

        // 2. Ambil catatan tidur siang pada tanggal terpilih
        $allTidurHariIni = AktivitasHarian::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->where('kategori', 'tidur')
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'asc')
            ->get();

        // 3. Petakan informasi tidur ke setiap ananda
        $anakList->transform(function ($anak) use ($allTidurHariIni) {
            $tidur = $allTidurHariIni->firstWhere('anak_id', $anak->id);

            $anak->record_tidur = $tidur;
            if ($tidur) {
                $detail = is_array($tidur->detail) ? $tidur->detail : (json_decode($tidur->detail, true) ?: []);
                $anak->jam_mulai = $detail['mulai'] ?? Carbon::parse($tidur->waktu)->format('H:i');
                $anak->jam_bangun = $detail['bangun'] ?? null;
                $anak->durasi = $detail['durasi'] ?? null;
                $anak->kualitas = $detail['kualitas'] ?? 'Nyenyak';
                $anak->catatan_tidur = $detail['catatan'] ?? $tidur->deskripsi;

                if (!empty($anak->jam_bangun)) {
                    $anak->status_tidur = 'selesai';
                } else {
                    $anak->status_tidur = 'sedang_tidur';
                }
            } else {
                $anak->status_tidur = 'belum';
                $anak->jam_mulai = null;
                $anak->jam_bangun = null;
                $anak->durasi = null;
                $anak->kualitas = null;
                $anak->catatan_tidur = null;
            }

            return $anak;
        });

        // 4. Hitung Metrik Pemantauan Tidur Siang
        $totalAnak = $anakList->count();
        $anakSedangTidur = $anakList->where('status_tidur', 'sedang_tidur')->count();
        $anakSelesaiTidur = $anakList->where('status_tidur', 'selesai')->count();
        $anakBelumTidur = $anakList->where('status_tidur', 'belum')->count();

        // 5. Filter Tampilan
        $displayAnak = $anakList;
        if ($statusFilter && $statusFilter !== 'semua') {
            $displayAnak = $displayAnak->filter(function ($item) use ($statusFilter) {
                return $item->status_tidur === $statusFilter;
            })->values();
        }
        if ($anakFilter) {
            $displayAnak = $displayAnak->where('id', $anakFilter)->values();
        }

        // 6. Paginasi Kartu Anak (Maksimal 2 Kolom ke samping)
        $page = Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 6;
        $totalItems = $displayAnak->count();

        $anakPaginated = new LengthAwarePaginator(
            $displayAnak->forPage($page, $perPage)->values(),
            $totalItems,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('orangtua.tidur.index', compact(
            'currentOrangtua',
            'anakList',
            'anakPaginated',
            'allTidurHariIni',
            'selectedDate',
            'search',
            'statusFilter',
            'anakFilter',
            'totalAnak',
            'anakSedangTidur',
            'anakSelesaiTidur',
            'anakBelumTidur'
        ));
    }
}
