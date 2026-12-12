<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiPendaftaranRequest;
use App\Models\Anak;
use App\Models\Kelompok;
use App\Models\Notifikasi;
use App\Models\Pendaftaran;
use App\Models\PenjemputResmi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    /**
     * Tampilkan daftar pendaftaran masuk dengan tab status & pencarian.
     */
    public function index(Request $request)
    {
        $query = Pendaftaran::with(['anak.kelompok', 'orangtua', 'diverifikasiOleh']);

        // Filter Tab Status
        $activeStatus = $request->get('status', 'semua');
        if (in_array($activeStatus, ['menunggu', 'diverifikasi', 'diterima', 'ditolak'])) {
            $query->where('status', $activeStatus);
        }

        // Filter Pencarian (Nama Anak, Orang Tua, atau Paket Layanan)
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('anak', function ($anakQ) use ($q) {
                    $anakQ->where('nama_lengkap', 'like', "%{$q}%")
                          ->orWhere('nama_panggilan', 'like', "%{$q}%");
                })->orWhereHas('orangtua', function ($ortuQ) use ($q) {
                    $ortuQ->where('name', 'like', "%{$q}%")
                          ->orWhere('no_hp', 'like', "%{$q}%");
                })->orWhere('paket_layanan', 'like', "%{$q}%");
            });
        }

        $pendaftarans = $query->latest('tanggal_daftar')->paginate(10)->withQueryString();

        // Hitung total per status untuk counter badges di tabs
        $totalSemua = Pendaftaran::count();
        $totalMenunggu = Pendaftaran::where('status', 'menunggu')->count();
        $totalDiterima = Pendaftaran::where('status', 'diterima')->count();
        $totalDitolak = Pendaftaran::where('status', 'ditolak')->count();

        // Daftar kelompok usia bersama pengasuhnya untuk penempatan & ploting saat verifikasi diterima
        $kelompoks = Kelompok::with('pengasuhs')->orderBy('nama_kelompok')->get();
        $pengasuhList = User::where('role', 'pengasuh')->orderBy('name')->get();

        return view('admin.pendaftaran.index', compact(
            'pendaftarans',
            'activeStatus',
            'totalSemua',
            'totalMenunggu',
            'totalDiterima',
            'totalDitolak',
            'kelompoks',
            'pengasuhList'
        ));
    }

    /**
     * Ambil data JSON pendaftaran untuk modal tinjau / detail.
     */
    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['anak.kelompok', 'orangtua', 'diverifikasiOleh'])->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $pendaftaran,
                'usia_anak' => $pendaftaran->anak ? $pendaftaran->anak->usia : '-',
                'tanggal_daftar_formatted' => $pendaftaran->tanggal_daftar ? $pendaftaran->tanggal_daftar->translatedFormat('d F Y') : '-',
                'tanggal_diverifikasi_formatted' => $pendaftaran->tanggal_diverifikasi ? $pendaftaran->tanggal_diverifikasi->translatedFormat('d F Y H:i') : null,
            ]);
        }

        return redirect()->route('admin.pendaftaran.index');
    }

    /**
     * Proses verifikasi pendaftaran (Terima / Tolak / Pending).
     */
    public function verifikasi(VerifikasiPendaftaranRequest $request, $id)
    {
        $pendaftaran = Pendaftaran::with('anak')->findOrFail($id);
        $validated = $request->validated();
        $adminId = $request->user()->id;

        DB::transaction(function () use ($pendaftaran, $validated, $adminId) {
            $pendaftaran->status = $validated['status'];
            $pendaftaran->catatan_admin = $validated['catatan_admin'] ?? null;
            $pendaftaran->tanggal_diverifikasi = Carbon::now();
            $pendaftaran->diverifikasi_oleh = $adminId;
            $pendaftaran->save();

            // Jika pendaftaran diterima, update kelompok, pengasuh penanggung jawab, dan status aktif anak
            if ($pendaftaran->anak) {
                if ($validated['status'] === 'diterima') {
                    $updateData = ['status_aktif' => true];
                    $kelompokId = $validated['kelompok_id'] ?? null;

                    // Fallback: jika belum dipilih kelompoknya, otomatis tentukan berdasarkan usia anak
                    if (!$kelompokId && $pendaftaran->anak->tanggal_lahir) {
                        $ageMonths = Carbon::parse($pendaftaran->anak->tanggal_lahir)->diffInMonths(Carbon::now());
                        $allKelompoks = Kelompok::all();
                        foreach ($allKelompoks as $kel) {
                            if (preg_match('/(\d+)\s*(bulan|thn|tahun)?\s*[-–]\s*(\d+)\s*(bulan|thn|tahun)/i', $kel->rentang_usia, $m)) {
                                $v1 = (int) $m[1];
                                $u1 = strtolower($m[2] ?? '');
                                $v2 = (int) $m[3];
                                $u2 = strtolower($m[4] ?? '');
                                if (!$u1) $u1 = $u2;
                                $minM = (str_contains($u1, 'th') || str_contains($u1, 'tahun')) ? $v1 * 12 : $v1;
                                $maxM = (str_contains($u2, 'th') || str_contains($u2, 'tahun')) ? $v2 * 12 : $v2;
                                if ($ageMonths >= $minM && $ageMonths <= $maxM) {
                                    $kelompokId = $kel->id;
                                    break;
                                }
                            }
                        }
                    }

                    if ($kelompokId) {
                        $updateData['kelompok_id'] = $kelompokId;
                    }
                    if (!empty($validated['pengasuh_id'])) {
                        $updateData['pengasuh_id'] = $validated['pengasuh_id'];
                    }
                    $pendaftaran->anak->update($updateData);

                    // Otomatis daftarkan orang tua sebagai penjemput resmi awal saat diterima
                    $ortu = $pendaftaran->orangtua ?? $pendaftaran->anak->orangtua;
                    if ($ortu) {
                        PenjemputResmi::firstOrCreate(
                            [
                                'anak_id'        => $pendaftaran->anak->id,
                                'nama_penjemput' => $ortu->name,
                            ],
                            [
                                'hubungan'     => 'Orang Tua / Wali',
                                'no_telepon'   => $ortu->no_hp ?? '-',
                                'status_aktif' => true,
                            ]
                        );
                    }
                } elseif ($validated['status'] === 'ditolak') {
                    $pendaftaran->anak->update(['status_aktif' => false]);
                }
            }
        });

        $namaAnak = $pendaftaran->anak->nama_lengkap ?? 'Calon Anak';
        $statusLabel = match($validated['status']) {
            'diterima' => 'DITERIMA',
            'ditolak'  => 'DITOLAK',
            default    => 'DIPERBARUI',
        };

        if ($pendaftaran->user_id) {
            $level = match($validated['status']) {
                'diterima' => 'success',
                'ditolak'  => 'danger',
                default    => 'info',
            };
            $pesanOrtu = "Status pendaftaran {$namaAnak} telah diperbarui menjadi {$statusLabel}."
                . (!empty($validated['catatan_admin']) ? " Catatan: {$validated['catatan_admin']}" : '');

            Notifikasi::kirim(
                $pendaftaran->user_id,
                "Pendaftaran {$namaAnak} {$statusLabel}",
                $pesanOrtu,
                'pendaftaran',
                $level,
                route('orangtua.pendaftaran.index')
            );
        }

        if ($validated['status'] === 'diterima' && !empty($pendaftaran->anak?->pengasuh_id)) {
            Notifikasi::kirim(
                $pendaftaran->anak->pengasuh_id,
                'Anak Binaan Baru',
                "{$namaAnak} telah diterima dan ditugaskan ke daftar anak binaan Anda.",
                'anak',
                'info',
                route('pengasuh.anak.index')
            );
        }

        return redirect()->back()->with('success', "Pendaftaran {$namaAnak} berhasil diverifikasi dengan status: {$statusLabel}!");
    }

    /**
     * Hapus berkas pendaftaran.
     */
    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->delete();

        return redirect()->back()->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
