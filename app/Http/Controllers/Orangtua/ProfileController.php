<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Http\Requests\Orangtua\UpdateProfileRequest;
use App\Models\Anak;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan Halaman Profil Akun Orang Tua
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // Ambil daftar anak aktif yang sudah resmi diterima di daycare di bawah orang tua ini
        $anaks = Anak::with(['kelompok', 'pengasuh'])
            ->where('user_id', $user->id)
            ->where('status_aktif', true)
            ->get();

        // Ambil riwayat pendaftaran anak
        $pendaftarans = Pendaftaran::with('anak.kelompok')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('orangtua.profil.index', compact('user', 'anaks', 'pendaftarans'));
    }

    /**
     * Perbarui data profil (Nama, WhatsApp, Alamat)
     */
    public function update(UpdateProfileRequest $request)
    {
        /** @var User $user */
        $user = $request->user();
        $data = collect($request->validated())->except(['foto_profil', 'hapus_foto'])->toArray();
        $data['foto_profil'] = $user->syncFotoProfil(
            $request->file('foto_profil'),
            $request->boolean('hapus_foto')
        );

        $user->update($data);

        return back()->with('success', 'Data profil Anda berhasil diperbarui!');
    }

    /**
     * Perbarui kata sandi akun
     */
    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.required'         => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.required'                 => 'Kata sandi baru wajib diisi.',
            'password.min'                      => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'                => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi akun Anda berhasil diperbarui!');
    }
}

