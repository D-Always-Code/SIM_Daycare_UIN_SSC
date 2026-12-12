<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Http\Requests\Orangtua\StorePenjemputRequest;
use App\Http\Requests\Orangtua\UpdatePenjemputRequest;
use App\Models\Anak;
use App\Models\PenjemputResmi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnakController extends Controller
{
    /**
     * Tampilkan daftar profil anak saya & manajemen penjemput resmi
     */
    public function index(Request $request)
    {
        // 1. Akun orang tua aktif dari autentikasi
        $currentOrangtua = Auth::user();

        // 2. Dapatkan seluruh data anak milik orang tua ini
        $anaks = Anak::with(['kelompok.pengasuhUtama', 'pengasuh', 'penjemputResmis'])
            ->where('user_id', $currentOrangtua?->id)
            ->where('status_aktif', true)
            ->orderBy('nama_lengkap')
            ->get();

        // 4. Hitung Metrik Ringkasan
        $totalAnak = $anaks->count();
        $totalPenjemput = PenjemputResmi::whereIn('anak_id', $anaks->pluck('id'))
            ->where('status_aktif', true)
            ->count();
        $totalKelompok = $anaks->pluck('kelompok_id')->filter()->unique()->count();
        $totalAlergi = $anaks->filter(function ($a) {
            return !empty(trim($a->riwayat_alergi ?? '')) || !empty(trim($a->catatan_medis ?? ''));
        })->count();

        return view('orangtua.anak.index', compact(
            'currentOrangtua',
            'anaks',
            'totalAnak',
            'totalPenjemput',
            'totalKelompok',
            'totalAlergi'
        ));
    }

    /**
     * Unggah atau perbarui foto profil anak milik orang tua yang sedang login.
     */
    public function updateFoto(Request $request, $id)
    {
        $anak = Anak::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Silakan pilih file foto anak terlebih dahulu.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'      => 'Ukuran foto anak maksimal 2 MB.',
        ]);

        $anak->update([
            'foto' => $anak->syncFoto($request->file('foto')),
        ]);

        return back()->with('success', "Foto {$anak->nama_lengkap} berhasil diperbarui!");
    }

    /**
     * Tambahkan penjemput resmi baru untuk ananda
     */
    public function storePenjemput(StorePenjemputRequest $request)
    {
        $currentOrangtua = $request->user();
        $validated = $request->validated();

        $anak = Anak::where('id', $validated['anak_id'])
            ->where('user_id', $currentOrangtua->id)
            ->firstOrFail();

        $fotoUrl = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = $file->hashName();
            $destinationPath = public_path('uploads/penjemput');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $fotoUrl = 'uploads/penjemput/' . $filename;
        }

        PenjemputResmi::create([
            'anak_id'        => $anak->id,
            'nama_penjemput' => $validated['nama_penjemput'],
            'hubungan'       => $validated['hubungan'],
            'no_telepon'     => $validated['no_telepon'],
            'foto'           => $fotoUrl,
            'status_aktif'   => true,
        ]);

        return redirect()->back()->with('success', "Penjemput resmi '{$validated['nama_penjemput']}' ({$validated['hubungan']}) berhasil didaftarkan untuk {$anak->nama_lengkap}.");
    }

    /**
     * Perbarui data penjemput resmi
     */
    public function updatePenjemput(UpdatePenjemputRequest $request, $id)
    {
        $currentOrangtua = $request->user();
        $validated = $request->validated();

        $penjemput = PenjemputResmi::with('anak')->findOrFail($id);

        if ($penjemput->anak->user_id !== $currentOrangtua->id) {
            abort(403, 'Anda tidak berwenang mengelola data penjemput ini.');
        }

        $updateData = [
            'nama_penjemput' => $validated['nama_penjemput'],
            'hubungan'       => $validated['hubungan'],
            'no_telepon'     => $validated['no_telepon'],
            'status_aktif'   => $validated['status_aktif'],
        ];

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = $file->hashName();
            $destinationPath = public_path('uploads/penjemput');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $updateData['foto'] = 'uploads/penjemput/' . $filename;
        }

        $penjemput->update($updateData);

        return redirect()->back()->with('success', "Data penjemput '{$penjemput->nama_penjemput}' berhasil diperbarui.");
    }

    /**
     * Hapus penjemput resmi
     */
    public function destroyPenjemput($id)
    {
        $currentOrangtua = Auth::user();

        $penjemput = PenjemputResmi::with('anak')->findOrFail($id);

        if ($penjemput->anak->user_id !== $currentOrangtua->id) {
            abort(403, 'Anda tidak berwenang menghapus data penjemput ini.');
        }

        $nama = $penjemput->nama_penjemput;
        $penjemput->delete();

        return redirect()->back()->with('success', "Penjemput resmi '{$nama}' berhasil dihapus dari daftar otoritas penjemputan.");
    }
}

