<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        // [DEMO MODE] Ambil 1 akun Admin jika DEMO_QUICK_LOGIN aktif
        $demoUsers = collect();
        if (config('app.demo_quick_login')) {
            $demoUsers = User::select('id', 'name', 'email', 'role')
                ->where('role', 'admin')
                ->orderBy('id')
                ->take(1)
                ->get();
        }

        return view('auth.login', compact('demoUsers'));
    }

    /**
     * [DEMO MODE] Login cepat 1-klik khusus akun Admin.
     */
    public function demoLogin(Request $request, User $user)
    {
        abort_unless(config('app.demo_quick_login') && $user->isAdmin(), 403);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectBasedOnRole($user)
            ->with('success', "Masuk sebagai {$user->name}.");
    }

    /**
     * Proses autentikasi login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            return $this->redirectBasedOnRole($user)
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return back()
            ->withErrors(['email' => 'Email atau password yang Anda masukkan salah.'])
            ->withInput($request->only('email', 'remember'));
    }

    /**
     * Tampilkan formulir registrasi mandiri untuk Orang Tua.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register');
    }

    /**
     * Proses registrasi akun Orang Tua baru.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|max:255|unique:users,email',
            'no_hp'                 => 'required|string|max:20',
            'alamat'                => 'required|string|max:500',
            'password'              => 'required|string|min:6|confirmed',
        ], [
            'name.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email ini sudah terdaftar. Silakan login.',
            'no_hp.required'        => 'Nomor WhatsApp / HP wajib diisi.',
            'alamat.required'       => 'Alamat domisili tempat tinggal wajib diisi.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'no_hp'    => $validated['no_hp'],
            'alamat'   => $validated['alamat'],
            'role'     => 'orangtua',
            'password' => Hash::make($validated['password']),
        ]);

        // Login otomatis setelah registrasi
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('orangtua.profil.index')
            ->with('success', 'Pendaftaran akun berhasil! Selamat datang di Daycare UIN SSC. Data profil Anda telah tersimpan.');
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Helper redirect sesuai role.
     */
    protected function redirectBasedOnRole(User $user)
    {
        return match ($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'pengasuh' => redirect()->route('pengasuh.dashboard'),
            'orangtua' => redirect()->route('orangtua.dashboard'),
            default    => redirect()->route('landing'),
        };
    }
}

