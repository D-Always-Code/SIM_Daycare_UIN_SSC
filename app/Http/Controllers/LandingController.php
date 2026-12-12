<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Kelompok;
use App\Models\User;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Tampilkan Landing Page Utama (Daycare UIN SSC Modern Clean)
     */
    public function index()
    {
        $kelompoks = Kelompok::withCount('anaks')
            ->with(['pengasuhs', 'pengasuhUtama'])
            ->orderBy('id')
            ->get();

        $totalAnak = Anak::where('status_aktif', true)->count();
        $totalPengasuh = User::where('role', 'pengasuh')->count();
        $totalKelompok = Kelompok::count();

        return view('landing', compact('kelompoks', 'totalAnak', 'totalPengasuh', 'totalKelompok'));
    }
}

