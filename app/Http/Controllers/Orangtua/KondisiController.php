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

class KondisiController extends Controller
{
    /**
     * Tampilkan pemantauan kondisi kesehatan ananda dari perspektif orang tua (Read Only).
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

        // 1. Ambil seluruh ananda aktif milik orang tua yang sedang login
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

        // 2. Ambil catatan kondisi kesehatan pada tanggal terpilih
        $allKondisiHariIni = AktivitasHarian::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->where('kategori', 'kesehatan')
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'desc')
            ->get();

        // 3. Tambahkan atribut helper ke setiap log kondisi
        $allKondisiHariIni->transform(function ($item) {
            $detail = is_array($item->detail) ? $item->detail : (json_decode($item->detail, true) ?: []);
            $suhuRaw = $detail['suhu'] ?? '36.5';
            $suhuNum = (float) filter_var($suhuRaw, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            $item->suhu_angka = $suhuNum > 0 ? $suhuNum : null;
            $item->is_demam = $item->suhu_angka && $item->suhu_angka >= 37.5;
            $item->kondisi_label = $detail['kondisi'] ?? $detail['gejala'] ?? 'Sehat';
            $item->status_penanganan = $detail['status_penanganan'] ?? ($item->is_demam ? 'perlu_perhatian' : 'normal');
            return $item;
        });

        // 4. Petakan kondisi terkini & riwayat hari ini ke tiap anak
        $anakList->transform(function ($anak) use ($allKondisiHariIni) {
            $anakLogs = $allKondisiHariIni->where('anak_id', $anak->id)->values();
            $anak->kondisi_terkini = $anakLogs->first();
            $anak->riwayat_kondisi = $anakLogs;
            return $anak;
        });

        // 5. Hitung metrik kesehatan anak milik orang tua
        $totalAnak = $anakList->count();
        $totalPemeriksaan = $allKondisiHariIni->count();

        $anakPerluPerhatian = $allKondisiHariIni->filter(function ($i) {
            return $i->is_demam
                || in_array($i->kondisi_label, ['Demam', 'Kurang Sehat', 'Rewel', 'Batuk'])
                || in_array($i->status_penanganan, ['perlu_perhatian', 'perlu_dijemput', 'dalam_observasi']);
        })->unique('anak_id')->count();

        $anakPerluDijemput = $allKondisiHariIni->where('status_penanganan', 'perlu_dijemput')->unique('anak_id')->count();
        $anakSudahDijemput = $allKondisiHariIni->where('status_penanganan', 'sudah_dijemput')->unique('anak_id')->count();
        $anakSehatNormal = max(0, $totalAnak - $anakPerluPerhatian);

        // 6. Filter tampilan anak
        $displayAnak = $anakList;

        if (!empty($anakFilter)) {
            $displayAnak = $displayAnak->where('id', $anakFilter)->values();
        }

        if ($statusFilter === 'perhatian') {
            $displayAnak = $displayAnak->filter(function ($anak) {
                $kondisi = $anak->kondisi_terkini;
                if (!$kondisi) return false;
                return $kondisi->is_demam
                    || in_array($kondisi->kondisi_label, ['Demam', 'Kurang Sehat', 'Rewel', 'Batuk'])
                    || in_array($kondisi->status_penanganan, ['perlu_perhatian', 'perlu_dijemput', 'dalam_observasi']);
            })->values();
        } elseif ($statusFilter === 'penjemputan') {
            $displayAnak = $displayAnak->filter(function ($anak) {
                $kondisi = $anak->kondisi_terkini;
                if (!$kondisi) return false;
                return in_array($kondisi->status_penanganan, ['perlu_dijemput', 'sudah_dijemput']);
            })->values();
        } elseif ($statusFilter === 'normal') {
            $displayAnak = $displayAnak->filter(function ($anak) {
                $kondisi = $anak->kondisi_terkini;
                if (!$kondisi) return true; // Belum ada keluhan dianggap normal
                return !$kondisi->is_demam && $kondisi->status_penanganan === 'normal';
            })->values();
        }

        // 7. Paginasi Card Anak (6 per halaman, maksimal 2 kolom pada Blade view)
        $page = Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 6;
        $totalCards = $displayAnak->count();
        $slicedItems = $displayAnak->slice(($page - 1) * $perPage, $perPage)->values();

        $anakPaginated = new LengthAwarePaginator(
            $slicedItems,
            $totalCards,
            $perPage,
            $page,
            [
                'path'  => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        return view('orangtua.kondisi.index', compact(
            'anakList',
            'anakPaginated',
            'allKondisiHariIni',
            'selectedDate',
            'search',
            'statusFilter',
            'anakFilter',
            'totalAnak',
            'totalPemeriksaan',
            'anakSehatNormal',
            'anakPerluPerhatian',
            'anakPerluDijemput',
            'anakSudahDijemput'
        ));
    }
}
