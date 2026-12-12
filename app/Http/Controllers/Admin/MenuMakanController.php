<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelompok;
use App\Models\MenuMakan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuMakanController extends Controller
{
    /**
     * Tampilkan daftar menu makan bulanan (Minggu 1-4, Senin - Jumat).
     */
    public function index(Request $request)
    {
        $daftarMinggu = MenuMakan::daftarMinggu();
        $daftarHari = MenuMakan::daftarHari();

        // Tentukan Minggu aktif (1..4)
        $todayMinggu = MenuMakan::getMingguFromCarbon(Carbon::today());
        $activeMinggu = (int) $request->get('minggu', $todayMinggu);
        if (!array_key_exists($activeMinggu, $daftarMinggu)) {
            $activeMinggu = 1;
        }

        // Tentukan Hari aktif (senin..jumat)
        $todayHari = MenuMakan::getHariFromCarbon(Carbon::today());
        $activeHari = $request->get('hari', $todayHari);
        if (!array_key_exists($activeHari, $daftarHari)) {
            $activeHari = 'senin';
        }

        $kelompokFilter = $request->get('kelompok_id');

        $query = MenuMakan::with(['kelompok', 'pembuat'])
            ->where('minggu_ke', $activeMinggu)
            ->where('hari', $activeHari);

        if ($kelompokFilter) {
            $query->where(function ($q) use ($kelompokFilter) {
                $q->where('kelompok_id', $kelompokFilter)
                  ->orWhereNull('kelompok_id');
            });
        }

        $menus = $query->orderByRaw("CASE sesi WHEN 'pagi' THEN 1 WHEN 'siang' THEN 2 WHEN 'sore' THEN 3 ELSE 4 END")->get();

        // Hitung statistik sesi pada hari dan minggu aktif
        $menuPagiCount = $menus->where('sesi', 'pagi')->count();
        $menuSiangCount = $menus->where('sesi', 'siang')->count();
        $menuSoreCount = $menus->where('sesi', 'sore')->count();
        $totalMenuHariAktif = $menus->count();

        // Hitung statistik per minggu dan total seluruhnya
        $totalMenuMingguAktif = MenuMakan::where('minggu_ke', $activeMinggu)->count();
        $totalSemuaMenu = MenuMakan::count();

        $kelompoks = Kelompok::orderBy('nama_kelompok')->get();

        return view('admin.menu-makan.index', compact(
            'menus',
            'daftarMinggu',
            'activeMinggu',
            'daftarHari',
            'activeHari',
            'kelompokFilter',
            'kelompoks',
            'menuPagiCount',
            'menuSiangCount',
            'menuSoreCount',
            'totalMenuHariAktif',
            'totalMenuMingguAktif',
            'totalSemuaMenu'
        ));
    }

    /**
     * Simpan menu makan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'minggu_ke'   => 'required|integer|in:1,2,3,4',
            'hari'        => 'required|in:senin,selasa,rabu,kamis,jumat',
            'sesi'        => 'required|in:pagi,siang,sore',
            'kelompok_id' => 'nullable|exists:kelompoks,id',
            'nama_menu'   => 'required|string|max:255',
        ]);

        $validated['created_by'] = Auth::id();

        MenuMakan::create($validated);

        $daftarHari = MenuMakan::daftarHari();
        $namaHari = $daftarHari[$validated['hari']] ?? ucfirst($validated['hari']);
        $sesiLabel = match($validated['sesi']) {
            'pagi' => 'Snack Pagi',
            'siang' => 'Makan Siang',
            'sore' => 'Snack Sore',
            default => ucfirst($validated['sesi']),
        };

        return redirect()->route('admin.menu-makan.index', [
            'minggu' => $validated['minggu_ke'],
            'hari'   => $validated['hari'],
        ])->with('success', "Menu {$sesiLabel} untuk Minggu {$validated['minggu_ke']} hari {$namaHari} berhasil disimpan.");
    }

    /**
     * Perbarui menu makan yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $menu = MenuMakan::findOrFail($id);

        $validated = $request->validate([
            'minggu_ke'   => 'required|integer|in:1,2,3,4',
            'hari'        => 'required|in:senin,selasa,rabu,kamis,jumat',
            'sesi'        => 'required|in:pagi,siang,sore',
            'kelompok_id' => 'nullable|exists:kelompoks,id',
            'nama_menu'   => 'required|string|max:255',
        ]);

        $menu->update($validated);

        return redirect()->route('admin.menu-makan.index', [
            'minggu' => $validated['minggu_ke'],
            'hari'   => $validated['hari'],
        ])->with('success', 'Menu makan berhasil diperbarui.');
    }

    /**
     * Hapus menu makan.
     */
    public function destroy($id)
    {
        $menu = MenuMakan::findOrFail($id);
        $minggu = $menu->minggu_ke;
        $hari = $menu->hari;
        $menu->delete();

        return redirect()->route('admin.menu-makan.index', [
            'minggu' => $minggu,
            'hari'   => $hari,
        ])->with('success', 'Menu makan berhasil dihapus dari jadwal.');
    }
}
