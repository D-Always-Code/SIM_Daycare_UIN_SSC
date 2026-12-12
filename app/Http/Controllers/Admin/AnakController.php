<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveMasterAnakRequest;
use App\Models\Anak;
use App\Models\Kelompok;
use App\Models\Notifikasi;
use App\Models\Pendaftaran;
use App\Models\PenjemputResmi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AnakController extends Controller
{
    /**
     * Tampilkan daftar master data anak dengan filter & pagination.
     */
    public function index(Request $request)
    {
        $query = Anak::sudahDiterima()
            ->with(['orangtua', 'kelompok.pengasuhUtama', 'pengasuh', 'kehadiranHariIni']);

        // Filter Pencarian (Nama / NIK)
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nama_panggilan', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%");
            });
        }

        // Filter Kelompok
        if ($request->filled('kelompok_id')) {
            $query->where('kelompok_id', $request->kelompok_id);
        }

        // Filter Jenis Kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Filter Status Aktif
        if ($request->has('status')) {
            if ($request->status === 'aktif') {
                $query->where('status_aktif', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('status_aktif', false);
            }
        }

        $anaks = $query->latest()->paginate(10)->withQueryString();

        $kelompoks = Kelompok::orderBy('nama_kelompok')->get();
        $orangtuas = User::where('role', 'orangtua')->orderBy('name')->get();

        $totalSemua = Anak::sudahDiterima()->count();
        $totalAktif = Anak::sudahDiterima()->where('status_aktif', true)->count();
        $totalNonaktif = Anak::sudahDiterima()->where('status_aktif', false)->count();

        return view('admin.anak.index', compact(
            'anaks',
            'kelompoks',
            'orangtuas',
            'totalSemua',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    /**
     * Simpan data anak baru ke database.
     */
    public function store(SaveMasterAnakRequest $request)
    {
        $validated = $request->validated();

        $generatedAccount = null;

        $fotoFile = $request->file('foto');

        $anak = DB::transaction(function () use ($validated, $fotoFile, &$generatedAccount) {
            $userId = $validated['user_id'] ?? null;

            // Jika user_id belum dipilih, buat akun orang tua baru secara otomatis
            if (!$userId && !empty($validated['nama_orangtua'])) {
                $slug = Str::slug($validated['nama_orangtua']);
                $email = $slug . rand(10, 99) . '@daycare.com';

                $ortu = User::create([
                    'name'     => $validated['nama_orangtua'],
                    'email'    => $email,
                    'password' => Hash::make('password123'),
                    'role'     => 'orangtua',
                    'no_hp'    => $validated['no_hp_orangtua'] ?? null,
                ]);

                $userId = $ortu->id;
                $generatedAccount = $email;
            }

            // Jika masih belum ada, default ke salah satu orang tua pertama di sistem
            if (!$userId) {
                $fallbackOrtu = User::where('role', 'orangtua')->first();
                $userId = $fallbackOrtu ? $fallbackOrtu->id : 1;
            }

            $newAnak = Anak::create([
                'user_id'        => $userId,
                'kelompok_id'    => $validated['kelompok_id'],
                'nama_lengkap'   => $validated['nama_lengkap'],
                'nama_panggilan' => $validated['nama_panggilan'] ?? null,
                'nik'            => $validated['nik'] ?? null,
                'jenis_kelamin'  => $validated['jenis_kelamin'],
                'tanggal_lahir'  => $validated['tanggal_lahir'],
                'tempat_lahir'   => $validated['tempat_lahir'] ?? null,
                'catatan_medis'  => $validated['catatan_medis'] ?? null,
                'riwayat_alergi' => $validated['riwayat_alergi'] ?? null,
                'status_aktif'   => true,
            ]);

            if ($fotoFile) {
                $newAnak->update(['foto' => $newAnak->syncFoto($fotoFile)]);
            }

            // Otomatis daftarkan orang tua sebagai penjemput resmi awal
            if ($userId) {
                $ortu = User::find($userId);
                if ($ortu) {
                    PenjemputResmi::firstOrCreate(
                        [
                            'anak_id'        => $newAnak->id,
                            'nama_penjemput' => $ortu->name,
                        ],
                        [
                            'hubungan'     => 'Orang Tua / Wali',
                            'no_telepon'   => $ortu->no_hp ?? '-',
                            'status_aktif' => true,
                        ]
                    );
                }
            }

            // Catat otomatis ke tabel pendaftarans sebagai pendaftaran langsung (offline) via Admin
            Pendaftaran::create([
                'anak_id'              => $newAnak->id,
                'user_id'              => $userId,
                'paket_layanan'        => 'Paket Reguler (Full Day Bulanan)',
                'status'               => 'diterima',
                'tanggal_daftar'       => now(),
                'tanggal_diverifikasi' => now(),
                'diverifikasi_oleh'    => Auth::id(),
                'catatan_admin'        => 'Pendaftaran langsung (offline) melalui Admin Daycare — berkas diverifikasi di tempat.',
            ]);

            return $newAnak;
        });

        $msg = "Data anak {$anak->nama_lengkap} berhasil ditambahkan dan tercatat di riwayat pendaftaran!";
        if ($generatedAccount) {
            $msg .= " Akun Orang Tua otomatis dibuat — Email: {$generatedAccount} | Password: password123";
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Ambil data JSON spesifik anak untuk modal edit / detail.
     */
    public function show($id)
    {
        $anak = Anak::with(['orangtua', 'kelompok.pengasuhUtama', 'pengasuh', 'kehadirans' => function ($q) {
            $q->latest('tanggal')->take(5);
        }])->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $anak,
                'usia' => $anak->usia,
                'formatted_tanggal_lahir' => $anak->tanggal_lahir ? $anak->tanggal_lahir->format('Y-m-d') : '',
            ]);
        }

        return redirect()->route('admin.anak.index');
    }

    /**
     * Perbarui data anak.
     */
    public function update(SaveMasterAnakRequest $request, $id)
    {
        $anak = Anak::findOrFail($id);
        $validated = collect($request->validated())->except(['foto'])->toArray();
        if ($request->hasFile('foto')) {
            $validated['foto'] = $anak->syncFoto($request->file('foto'));
        }
        $pengasuhLamaId = $anak->pengasuh_id;

        $anak->update($validated);

        if (!empty($anak->pengasuh_id) && (int) $anak->pengasuh_id !== (int) $pengasuhLamaId) {
            Notifikasi::kirim(
                (int) $anak->pengasuh_id,
                'Anak Binaan Baru',
                "{$anak->nama_lengkap} telah ditugaskan ke daftar anak binaan Anda.",
                'anak',
                'info',
                route('pengasuh.anak.index')
            );
        }

        if ($pengasuhLamaId && (int) $anak->pengasuh_id !== (int) $pengasuhLamaId) {
            Notifikasi::kirim(
                (int) $pengasuhLamaId,
                'Anak Binaan Dipindahkan',
                "{$anak->nama_lengkap} telah dipindahkan dari daftar anak binaan Anda.",
                'anak',
                'info',
                route('pengasuh.anak.index')
            );
        }

        return redirect()->back()->with('success', "Data anak {$anak->nama_lengkap} berhasil diperbarui!");
    }

    /**
     * Hapus data anak.
     */
    public function destroy($id)
    {
        $anak = Anak::findOrFail($id);
        $nama = $anak->nama_lengkap;
        $anak->delete();

        return redirect()->back()->with('success', "Data anak {$nama} berhasil dihapus dari sistem!");
    }
}
