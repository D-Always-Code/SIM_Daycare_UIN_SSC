<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Kelompok;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnakController extends Controller
{
    /**
     * Tampilkan data profil lengkap anak yang menjadi tanggung jawab pengasuh
     */
    public function index(Request $request)
    {
        // 1. Akun pengasuh aktif langsung dari autentikasi
        $currentPengasuh = Auth::user();

        // 2. Dapatkan kelompok yang diampu oleh pengasuh ini
        $kelompok = $currentPengasuh?->kelompoks()->first()
            ?? Kelompok::where('pengasuh_utama_id', $currentPengasuh?->id)->first()
            ?? Anak::where('pengasuh_id', $currentPengasuh?->id)->first()?->kelompok;

        // 3. Query anak binaan pengasuh ini
        $search = $request->get('search');
        $gender = $request->get('gender');
        $scope = $request->get('scope', 'saya'); // 'saya' (default: tanggung jawab saya) atau 'kelompok' (seluruh kelas)

        $anakQuery = Anak::with([
            'orangtua',
            'kelompok',
            'pengasuh',
            'penjemputResmis' => function ($q) {
                $q->where('status_aktif', true);
            },
            'kehadiranHariIni',
        ])
        ->where('status_aktif', true);

        if ($scope === 'kelompok' && $kelompok) {
            $anakQuery->where('kelompok_id', $kelompok->id);
        } else {
            $anakQuery->where('pengasuh_id', $currentPengasuh?->id);
        }

        if ($search) {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if ($gender && in_array($gender, ['L', 'P'])) {
            $anakQuery->where('jenis_kelamin', $gender);
        }

        $anakList = $anakQuery->orderBy('nama_lengkap')->paginate(9)->withQueryString();

        // 4. Hitung Metrik Statistik Binaan
        $allBinaan = Anak::where('status_aktif', true);
        if ($scope === 'kelompok' && $kelompok) {
            $allBinaan->where('kelompok_id', $kelompok->id);
        } else {
            $allBinaan->where('pengasuh_id', $currentPengasuh?->id);
        }
        $allBinaanList = $allBinaan->get();

        $totalAnak = $allBinaanList->count();
        $totalLaki = $allBinaanList->where('jenis_kelamin', 'L')->count();
        $totalPerempuan = $allBinaanList->where('jenis_kelamin', 'P')->count();
        $totalPunyaCatatanMedis = $allBinaanList->filter(function ($a) {
            return !empty(trim($a->catatan_medis ?? '')) || !empty(trim($a->riwayat_alergi ?? ''));
        })->count();

        return view('pengasuh.anak.index', compact(
            'currentPengasuh',
            'kelompok',
            'anakList',
            'search',
            'gender',
            'scope',
            'totalAnak',
            'totalLaki',
            'totalPerempuan',
            'totalPunyaCatatanMedis'
        ));
    }
}

