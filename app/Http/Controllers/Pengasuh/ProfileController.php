<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengasuh\UpdateProfileRequest;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan Halaman Profil Akun Pengasuh
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // 1. Dapatkan data kelompok yang diampu oleh pengasuh ini
        $kelompok = $user->kelompoks()->first()
            ?? Kelompok::where('pengasuh_utama_id', $user->id)->first()
            ?? Anak::where('pengasuh_id', $user->id)->first()?->kelompok;

        // 2. Cek apakah pengasuh ini bertindak sebagai koordinator kelompok
        $isKoordinator = Kelompok::where('pengasuh_utama_id', $user->id)->exists();

        // 3. Anak-anak yang secara personal diploting ke pengasuh ini oleh admin
        $anaks = Anak::with('kelompok')
            ->where('status_aktif', true)
            ->where('pengasuh_id', $user->id)
            ->orderBy('nama_lengkap')
            ->get();

        // 4. Statistik kontribusi harian
        $totalAktivitas = AktivitasHarian::where('pengasuh_id', $user->id)->count();
        $totalKehadiran = Kehadiran::where('pengasuh_id', $user->id)->count();

        return view('pengasuh.profil.index', compact(
            'user',
            'kelompok',
            'isKoordinator',
            'anaks',
            'totalAktivitas',
            'totalKehadiran'
        ));
    }

    /**
     * Perbarui data profil (Nama, Email, WhatsApp, Alamat)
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
     * Perbarui kata sandi akun pengasuh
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

