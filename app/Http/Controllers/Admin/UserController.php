<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Models\Kelompok;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan data master akun Orang Tua / Wali.
     */
    public function orangtua(Request $request)
    {
        $query = User::with(['anaks' => fn ($q) => $q->where('status_aktif', true)->with('kelompok')])
            ->where('role', 'orangtua')
            ->withCount(['anaks' => fn ($q) => $q->where('status_aktif', true)]);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('no_hp', 'like', "%{$q}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $totalOrangTua = User::where('role', 'orangtua')->count();
        $ortuDenganAnak = User::where('role', 'orangtua')->whereHas('anaks', fn ($q) => $q->where('status_aktif', true))->count();
        $totalAnakTerkait = \App\Models\Anak::where('status_aktif', true)->count();

        return view('admin.users.orangtua', compact(
            'users',
            'totalOrangTua',
            'ortuDenganAnak',
            'totalAnakTerkait'
        ));
    }

    /**
     * Tampilkan data master akun Pengasuh Daycare.
     */
    public function pengasuh(Request $request)
    {
        $query = User::with(['kelompok', 'kelompoks', 'anakAsuh'])
            ->withCount('anakAsuh')
            ->where('role', 'pengasuh');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('no_hp', 'like', "%{$q}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $totalPengasuh = User::where('role', 'pengasuh')->count();
        $pengasuhBertugas = User::where('role', 'pengasuh')
            ->where(fn($q) => $q->has('kelompoks')->orHas('kelompok')->orHas('anakAsuh'))
            ->count();
        $totalAnakDiasuh = \App\Models\Anak::where('status_aktif', true)->whereNotNull('pengasuh_id')->count();
        $kelompoks = Kelompok::orderBy('nama_kelompok')->get();

        return view('admin.users.pengasuh', compact(
            'users',
            'totalPengasuh',
            'pengasuhBertugas',
            'totalAnakDiasuh',
            'kelompoks'
        ));
    }

    /**
     * Simpan akun pengguna baru (Orang Tua / Pengasuh).
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password'] ?? 'password123'),
            'role'     => $validated['role'],
            'no_hp'    => $validated['no_hp'] ?? null,
            'alamat'   => $validated['alamat'] ?? null,
        ]);

        $roleLabel = ucfirst($validated['role']);
        return redirect()->back()->with('success', "Akun {$roleLabel} {$validated['name']} berhasil dibuat!");
    }

    /**
     * Perbarui data profil akun pengguna.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:500',
        ]);

        $data = [
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'no_hp'  => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->back()->with('success', "Akun {$user->name} berhasil diperbarui!");
    }

    /**
     * Hapus akun pengguna.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === \Illuminate\Support\Facades\Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
        }

        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Akun Administrator tidak dapat dihapus.');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->back()->with('success', "Akun {$nama} berhasil dihapus.");
    }
}
