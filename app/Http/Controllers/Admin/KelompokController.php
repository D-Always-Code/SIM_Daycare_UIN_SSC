<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveKelompokRequest;
use App\Models\Anak;
use App\Models\Kelompok;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelompokController extends Controller
{
    /**
     * Tampilkan manajemen kelompok usia, rasio kapasitas, dan ploting pengasuh.
     */
    public function index()
    {
        $kelompoks = Kelompok::with([
            'pengasuhUtama',
            'pengasuhs',
            'anaks' => function ($q) {
                $q->where('status_aktif', true)->with('pengasuh')->orderBy('nama_lengkap');
            }
        ])
        ->withCount(['anaks as total_anak_aktif' => function ($q) {
            $q->where('status_aktif', true);
        }])
        ->orderBy('nama_kelompok')
        ->get();

        // Daftar semua pengasuh beserta kelompok tempat mereka saat ini ditugaskan (jika ada)
        $pengasuhList = User::where('role', 'pengasuh')
            ->with(['kelompoks' => function ($q) {
                $q->select('kelompoks.id', 'kelompoks.nama_kelompok');
            }])
            ->orderBy('name')
            ->get();

        // Data statistik agregat
        $totalKelompok = $kelompoks->count();
        $totalKapasitas = $kelompoks->sum('kapasitas');
        $totalAnakAktif = $kelompoks->sum('total_anak_aktif');
        $totalPengasuh = $pengasuhList->count();

        // Pengasuh yang sudah ditugaskan ke kelompok
        $pengasuhBertugasIds = \Illuminate\Support\Facades\DB::table('kelompok_pengasuh')
            ->pluck('user_id')
            ->merge($kelompoks->pluck('pengasuh_utama_id')->filter())
            ->unique();
        $pengasuhBertugas = $pengasuhBertugasIds->count();

        $occupancyRate = $totalKapasitas > 0 ? round(($totalAnakAktif / $totalKapasitas) * 100, 1) : 0;

        // Anak yang belum diplot ke kelompok mana pun
        $anakTanpaKelompok = Anak::whereNull('kelompok_id')
            ->where('status_aktif', true)
            ->with('pengasuh')
            ->get();

        return view('admin.kelompok.index', compact(
            'kelompoks',
            'pengasuhList',
            'totalKelompok',
            'totalKapasitas',
            'totalAnakAktif',
            'totalPengasuh',
            'pengasuhBertugas',
            'occupancyRate',
            'anakTanpaKelompok'
        ));
    }

    /**
     * Simpan kelompok baru.
     */
    public function store(SaveKelompokRequest $request)
    {
        $validated = $request->validated();
        $pengasuhIds = array_filter(array_map('intval', $request->input('pengasuh_ids', [])));

        // 1. Validasi: Pastikan pengasuh yang dipilih belum ditugaskan di kelompok lain mana pun
        if (!empty($pengasuhIds)) {
            $conflicting = DB::table('kelompok_pengasuh')
                ->whereIn('user_id', $pengasuhIds)
                ->join('users', 'kelompok_pengasuh.user_id', '=', 'users.id')
                ->join('kelompoks', 'kelompok_pengasuh.kelompok_id', '=', 'kelompoks.id')
                ->select('users.name as pengasuh_name', 'kelompoks.nama_kelompok')
                ->first();

            if ($conflicting) {
                return redirect()->back()
                    ->withErrors(['pengasuh_ids' => "Pengasuh {$conflicting->pengasuh_name} sudah bertugas di {$conflicting->nama_kelompok}."])
                    ->withInput();
            }
        }

        // 2. Koordinator manual: TIDAK dipilih otomatis, hanya disimpan jika dipilih secara eksplisit
        $pengasuhUtamaId = $request->filled('pengasuh_utama_id') ? (int) $request->input('pengasuh_utama_id') : null;
        if ($pengasuhUtamaId && !in_array($pengasuhUtamaId, $pengasuhIds, true)) {
            $pengasuhUtamaId = null;
        }
        $validated['pengasuh_utama_id'] = $pengasuhUtamaId;

        $kelompok = Kelompok::create($validated);

        if (!empty($pengasuhIds)) {
            $kelompok->pengasuhs()->sync($pengasuhIds);
        }

        return redirect()->back()->with('success', "Kelompok {$validated['nama_kelompok']} berhasil dibuat dengan " . count($pengasuhIds) . " pengasuh!");
    }

    /**
     * Perbarui data kelompok & ploting pengasuh.
     */
    public function update(SaveKelompokRequest $request, $id)
    {
        $kelompok = Kelompok::findOrFail($id);
        $validated = $request->validated();
        $pengasuhIds = array_filter(array_map('intval', $request->input('pengasuh_ids', [])));

        // 1. Validasi: Pastikan pengasuh yang dipilih tidak sedang bertugas di kelompok LAIN
        if (!empty($pengasuhIds)) {
            $conflicting = DB::table('kelompok_pengasuh')
                ->whereIn('user_id', $pengasuhIds)
                ->where('kelompok_id', '!=', $id)
                ->join('users', 'kelompok_pengasuh.user_id', '=', 'users.id')
                ->join('kelompoks', 'kelompok_pengasuh.kelompok_id', '=', 'kelompoks.id')
                ->select('users.name as pengasuh_name', 'kelompoks.nama_kelompok')
                ->first();

            if ($conflicting) {
                return redirect()->back()
                    ->withErrors(['pengasuh_ids' => "Pengasuh {$conflicting->pengasuh_name} sudah bertugas di {$conflicting->nama_kelompok}."])
                    ->withInput();
            }
        }

        // 2. Koordinator manual: jika koordinator dicopot dari checklist pengasuh, otomatis kosongkan koordinator!
        $pengasuhUtamaId = $request->filled('pengasuh_utama_id') ? (int) $request->input('pengasuh_utama_id') : null;
        if ($pengasuhUtamaId && !in_array($pengasuhUtamaId, $pengasuhIds, true)) {
            $pengasuhUtamaId = null;
        }
        $validated['pengasuh_utama_id'] = $pengasuhUtamaId;

        $kelompok->update($validated);
        $kelompok->pengasuhs()->sync($pengasuhIds);

        // 3. Bersihkan pengasuh_id anak di kelompok ini jika pengasuhnya dicopot dari kelompok
        Anak::where('kelompok_id', $kelompok->id)
            ->whereNotIn('pengasuh_id', $pengasuhIds)
            ->update(['pengasuh_id' => null]);

        return redirect()->back()->with('success', "Kelompok {$kelompok->nama_kelompok} berhasil diperbarui!");
    }

    /**
     * Copot seorang pengasuh dari kelompok secara langsung.
     */
    public function copotPengasuh($kelompokId, $pengasuhId)
    {
        $kelompok = Kelompok::findOrFail($kelompokId);
        $pengasuh = User::where('role', 'pengasuh')->findOrFail($pengasuhId);

        // Lepaskan dari pivot kelompok_pengasuh
        $kelompok->pengasuhs()->detach($pengasuhId);

        // Jika pengasuh ini menjabat sebagai koordinator, kosongkan koordinator
        if ($kelompok->pengasuh_utama_id == $pengasuhId) {
            $kelompok->update(['pengasuh_utama_id' => null]);
        }

        // Kosongkan pengasuh_id anak di kelompok ini yang diasuh oleh beliau
        Anak::where('kelompok_id', $kelompokId)
            ->where('pengasuh_id', $pengasuhId)
            ->update(['pengasuh_id' => null]);

        return redirect()->back()->with('success', "Pengasuh {$pengasuh->name} berhasil dicopot dari {$kelompok->nama_kelompok}.");
    }

    /**
     * Hapus kelompok.
     */
    public function destroy($id)
    {
        $kelompok = Kelompok::withCount('anaks')->findOrFail($id);

        // Kosongkan penempatan anak sebelum kelompok dihapus
        Anak::where('kelompok_id', $id)->update(['kelompok_id' => null, 'pengasuh_id' => null]);

        // Lepaskan semua pengasuh
        $kelompok->pengasuhs()->detach();

        $nama = $kelompok->nama_kelompok;
        $kelompok->delete();

        return redirect()->back()->with('success', "Kelompok {$nama} berhasil dihapus.");
    }

    /**
     * Pindahkan anak ke kelompok lain & atur pengasuh penanggung jawab.
     */
    public function pindahAnak(Request $request)
    {
        $validated = $request->validate([
            'anak_id'     => 'required|exists:anaks,id',
            'kelompok_id' => 'required|exists:kelompoks,id',
            'pengasuh_id' => 'nullable|exists:users,id',
        ]);

        $anak = Anak::findOrFail($validated['anak_id']);
        $kelompokTujuan = Kelompok::findOrFail($validated['kelompok_id']);
        $pengasuhLamaId = $anak->pengasuh_id;
        $pengasuhBaruId = $validated['pengasuh_id'] ?? null;

        $anak->update([
            'kelompok_id' => $kelompokTujuan->id,
            'pengasuh_id' => $pengasuhBaruId,
        ]);

        if ($pengasuhBaruId && (int) $pengasuhBaruId !== (int) $pengasuhLamaId) {
            Notifikasi::kirim(
                (int) $pengasuhBaruId,
                'Anak Binaan Baru',
                "{$anak->nama_lengkap} diploting ke {$kelompokTujuan->nama_kelompok} sebagai anak binaan Anda.",
                'anak',
                'info',
                route('pengasuh.anak.index')
            );
        }

        if ($pengasuhLamaId && (int) $pengasuhBaruId !== (int) $pengasuhLamaId) {
            Notifikasi::kirim(
                (int) $pengasuhLamaId,
                'Anak Binaan Dipindahkan',
                "{$anak->nama_lengkap} telah dipindahkan dari daftar anak binaan Anda.",
                'anak',
                'info',
                route('pengasuh.anak.index')
            );
        }

        $anak->load('pengasuh');
        $pengasuhNama = $anak->pengasuh ? " diasuh oleh {$anak->pengasuh->name}" : "";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pengasuh {$anak->nama_lengkap} berhasil diperbarui{$pengasuhNama}!",
                'pengasuh_id' => $anak->pengasuh_id,
                'pengasuh_nama' => $anak->pengasuh?->name,
            ]);
        }

        return redirect()->back()->with('success', "Ploting anak {$anak->nama_lengkap} ke {$kelompokTujuan->nama_kelompok}{$pengasuhNama} berhasil diperbarui!");
    }
}
