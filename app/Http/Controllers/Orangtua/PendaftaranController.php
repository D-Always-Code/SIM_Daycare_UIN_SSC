<?php

namespace App\Http\Controllers\Orangtua;

use App\Http\Controllers\Controller;
use App\Http\Requests\Orangtua\StorePendaftaranRequest;
use App\Models\Anak;
use App\Models\Notifikasi;
use App\Models\Pendaftaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    /**
     * Tampilkan riwayat pengajuan pendaftaran anak baru oleh orang tua
     */
    public function index(Request $request)
    {
        // 1. Akun orang tua aktif dari autentikasi
        $currentOrangtua = Auth::user();

        // 2. Query berkas pendaftaran milik orang tua aktif
        $statusFilter = $request->get('status', 'semua');
        $search = $request->get('q');

        $query = Pendaftaran::with(['anak.kelompok', 'diverifikasiOleh'])
            ->where('user_id', $currentOrangtua?->id);

        if (in_array($statusFilter, ['menunggu', 'diverifikasi', 'diterima', 'ditolak'])) {
            $query->where('status', $statusFilter);
        }

        if ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('paket_layanan', 'like', "%{$search}%")
                    ->orWhereHas('anak', function ($q) use ($search) {
                        $q->where('nama_lengkap', 'like', "%{$search}%")
                          ->orWhere('nama_panggilan', 'like', "%{$search}%")
                          ->orWhere('nik', 'like', "%{$search}%");
                    });
            });
        }

        $pendaftarans = $query->latest('tanggal_daftar')->get();

        // 4. Hitung Metrik Ringkasan Status
        $allPendaftarans = Pendaftaran::where('user_id', $currentOrangtua?->id)->get();
        $totalSemua = $allPendaftarans->count();
        $totalMenunggu = $allPendaftarans->whereIn('status', ['menunggu', 'diverifikasi'])->count();
        $totalDiterima = $allPendaftarans->where('status', 'diterima')->count();
        $totalDitolak = $allPendaftarans->where('status', 'ditolak')->count();

        return view('orangtua.pendaftaran.index', compact(
            'currentOrangtua',
            'pendaftarans',
            'statusFilter',
            'search',
            'totalSemua',
            'totalMenunggu',
            'totalDiterima',
            'totalDitolak'
        ));
    }

    /**
     * Kirim pendaftaran anak baru ke daycare
     */
    public function store(StorePendaftaranRequest $request)
    {
        $validated = $request->validated();
        $currentOrangtua = $request->user();

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = $file->hashName();
            $destinationPath = public_path('uploads/anak');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $fotoPath = 'uploads/anak/' . $filename;
        }

        $berkasAktaPath = null;
        if ($request->hasFile('berkas_akta')) {
            $fileAkta = $request->file('berkas_akta');
            $filenameAkta = $fileAkta->hashName();
            $destinationPath = public_path('uploads/berkas');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $fileAkta->move($destinationPath, $filenameAkta);
            $berkasAktaPath = 'uploads/berkas/' . $filenameAkta;
        }

        $berkasKkPath = null;
        if ($request->hasFile('berkas_kk')) {
            $fileKk = $request->file('berkas_kk');
            $filenameKk = $fileKk->hashName();
            $destinationPath = public_path('uploads/berkas');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $fileKk->move($destinationPath, $filenameKk);
            $berkasKkPath = 'uploads/berkas/' . $filenameKk;
        }

        $buktiPembayaranPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $fileBayar = $request->file('bukti_pembayaran');
            $filenameBayar = $fileBayar->hashName();
            $destinationPath = public_path('uploads/berkas');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $fileBayar->move($destinationPath, $filenameBayar);
            $buktiPembayaranPath = 'uploads/berkas/' . $filenameBayar;
        }

        $catatanMedisFinal = $validated['catatan_medis'] ?? $validated['catatan_khusus'] ?? null;
        $riwayatAlergiFinal = $validated['riwayat_alergi'] ?? null;

        DB::transaction(function () use ($validated, $currentOrangtua, $fotoPath, $berkasAktaPath, $berkasKkPath, $buktiPembayaranPath, $catatanMedisFinal, $riwayatAlergiFinal) {
            $anak = Anak::create([
                'user_id'        => $currentOrangtua->id,
                'kelompok_id'    => null,
                'nama_lengkap'   => $validated['nama_lengkap'],
                'nama_panggilan' => $validated['nama_panggilan'] ?? null,
                'nik'            => $validated['nik'] ?? null,
                'jenis_kelamin'  => $validated['jenis_kelamin'],
                'tanggal_lahir'  => $validated['tanggal_lahir'],
                'tempat_lahir'   => $validated['tempat_lahir'] ?? null,
                'foto'           => $fotoPath,
                'riwayat_alergi' => $riwayatAlergiFinal,
                'catatan_medis'  => $catatanMedisFinal,
                'status_aktif'   => false,
            ]);

            Pendaftaran::create([
                'anak_id'          => $anak->id,
                'user_id'          => $currentOrangtua->id,
                'paket_layanan'    => $validated['paket_layanan'],
                'berkas_akta'      => $berkasAktaPath,
                'berkas_kk'        => $berkasKkPath,
                'bukti_pembayaran' => $buktiPembayaranPath,
                'tanggal_daftar'   => Carbon::today(),
                'status'           => 'menunggu',
                'catatan_admin'    => null,
            ]);
        });

        Notifikasi::kirimKeRole(
            'admin',
            'Pendaftaran Anak Baru',
            "{$currentOrangtua->name} mendaftarkan {$validated['nama_lengkap']} ({$validated['paket_layanan']}).",
            'pendaftaran',
            'info',
            route('admin.pendaftaran.index')
        );

        return redirect()->route('orangtua.pendaftaran.index')
            ->with('success', "Pendaftaran calon anak '{$validated['nama_lengkap']}' berhasil dikirim! Menunggu verifikasi dari Admin Daycare.");
    }

    /**
     * Perbarui & ajukan ulang pendaftaran yang ditolak atau masih menunggu
     */
    public function update(StorePendaftaranRequest $request, $id)
    {
        $currentOrangtua = $request->user();
        $pendaftaran = Pendaftaran::with('anak')
            ->where('user_id', $currentOrangtua->id)
            ->findOrFail($id);

        if ($pendaftaran->status === 'diterima') {
            return redirect()->back()->with('error', 'Pendaftaran yang sudah diterima tidak dapat diubah.');
        }

        $validated = $request->validated();

        $fotoPath = $this->simpanUpload($request, 'foto', 'uploads/anak') ?? $pendaftaran->anak?->foto;
        $berkasAktaPath = $this->simpanUpload($request, 'berkas_akta', 'uploads/berkas') ?? $pendaftaran->berkas_akta;
        $berkasKkPath = $this->simpanUpload($request, 'berkas_kk', 'uploads/berkas') ?? $pendaftaran->berkas_kk;
        $buktiPembayaranPath = $this->simpanUpload($request, 'bukti_pembayaran', 'uploads/berkas') ?? $pendaftaran->bukti_pembayaran;

        $catatanMedisFinal = $validated['catatan_medis'] ?? $validated['catatan_khusus'] ?? null;
        $riwayatAlergiFinal = $validated['riwayat_alergi'] ?? null;

        DB::transaction(function () use ($pendaftaran, $validated, $fotoPath, $berkasAktaPath, $berkasKkPath, $buktiPembayaranPath, $catatanMedisFinal, $riwayatAlergiFinal) {
            if ($pendaftaran->anak) {
                $pendaftaran->anak->update([
                    'nama_lengkap'   => $validated['nama_lengkap'],
                    'nama_panggilan' => $validated['nama_panggilan'] ?? null,
                    'nik'            => $validated['nik'] ?? null,
                    'jenis_kelamin'  => $validated['jenis_kelamin'],
                    'tanggal_lahir'  => $validated['tanggal_lahir'],
                    'tempat_lahir'   => $validated['tempat_lahir'] ?? null,
                    'foto'           => $fotoPath,
                    'riwayat_alergi' => $riwayatAlergiFinal,
                    'catatan_medis'  => $catatanMedisFinal,
                ]);
            }

            $pendaftaran->update([
                'paket_layanan'        => $validated['paket_layanan'],
                'berkas_akta'          => $berkasAktaPath,
                'berkas_kk'            => $berkasKkPath,
                'bukti_pembayaran'     => $buktiPembayaranPath,
                'status'               => 'menunggu',
                'tanggal_diverifikasi' => null,
                'diverifikasi_oleh'    => null,
            ]);
        });

        Notifikasi::kirimKeRole(
            'admin',
            'Pendaftaran Diajukan Ulang',
            "{$currentOrangtua->name} memperbarui dan mengajukan ulang pendaftaran {$validated['nama_lengkap']}.",
            'pendaftaran',
            'info',
            route('admin.pendaftaran.index')
        );

        return redirect()->route('orangtua.pendaftaran.index')
            ->with('success', "Pendaftaran '{$validated['nama_lengkap']}' berhasil diperbarui dan diajukan ulang ke Admin.");
    }

    private function simpanUpload(Request $request, string $field, string $folder): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }
        $file = $request->file($field);
        $filename = $file->hashName();
        $destinationPath = public_path($folder);
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        $file->move($destinationPath, $filename);
        return $folder . '/' . $filename;
    }

    /**
     * Batalkan pengajuan pendaftaran (hanya jika status masih menunggu)
     */
    public function destroy(Request $request, $id)
    {
        $currentOrangtua = Auth::user();

        $pendaftaran = Pendaftaran::with('anak')
            ->where('user_id', $currentOrangtua->id)
            ->findOrFail($id);

        if ($pendaftaran->status === 'diterima') {
            return redirect()->back()->with('error', 'Pendaftaran yang telah diterima tidak dapat dibatalkan secara mandiri. Silakan hubungi pihak Admin Daycare.');
        }

        $namaAnak = $pendaftaran->anak?->nama_lengkap ?? 'Calon Anak';
        $anak = $pendaftaran->anak;

        DB::transaction(function () use ($pendaftaran, $anak) {
            $pendaftaran->delete();

            if ($anak && !$anak->status_aktif) {
                $anak->delete();
            }
        });

        return redirect()->back()->with('success', "Pengajuan pendaftaran calon ananda '{$namaAnak}' berhasil dibatalkan.");
    }
}

