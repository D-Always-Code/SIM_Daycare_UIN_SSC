<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kelompok;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class KondisiController extends Controller
{
    /**
     * Tampilkan pemantauan kondisi kesehatan operasional & insiden anak daycare (Layout Card Per Anak).
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $statusFilter = $request->get('status', 'semua');
        $kelompokFilter = $request->get('kelompok_id');
        $search = $request->get('search');

        // 1. Ambil seluruh anak aktif sesuai filter kelompok & pencarian
        $anakQuery = Anak::with(['kelompok', 'orangtua'])
            ->where('status_aktif', true);

        if ($kelompokFilter) {
            $anakQuery->where('kelompok_id', $kelompokFilter);
        }

        if ($search) {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%");
            });
        }

        $anakList = $anakQuery->orderBy('nama_lengkap')->get();
        $anakIds = $anakList->pluck('id')->toArray();

        // 2. Catatan kondisi kesehatan pada tanggal terpilih
        $allKondisiHariIni = AktivitasHarian::with(['anak.orangtua', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->where('kategori', 'kesehatan')
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'desc')
            ->get();

        // 3. Tambahkan atribut helper ke setiap log kondisi
        $allKondisiHariIni->transform(function ($item) {
            $detail = is_array($item->detail) ? $item->detail : (json_decode($item->detail, true) ?: []);
            $suhuRaw = $detail['suhu'] ?? '36.5';
            $suhuNum = (float) filter_var($suhuRaw, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            $item->suhu_angka = $suhuNum > 0 ? $suhuNum : null;
            $item->is_demam = $item->suhu_angka && $item->suhu_angka >= 37.5;
            $item->kondisi_label = $detail['kondisi'] ?? $detail['gejala'] ?? 'Sehat';
            $item->status_penanganan = $detail['status_penanganan'] ?? ($item->is_demam ? 'perlu_perhatian' : 'normal');
            return $item;
        });

        // 4. Petakan Kondisi Terkini ke Tiap Anak
        $anakList->transform(function ($anak) use ($allKondisiHariIni) {
            $latest = $allKondisiHariIni->where('anak_id', $anak->id)->first();
            $anak->kondisi_terkini = $latest;
            return $anak;
        });

        // 5. Hitung Metrik Operasional Kesehatan
        $totalAnak = $anakList->count();
        $totalPemeriksaan = $allKondisiHariIni->count();

        $anakPerluPerhatian = $allKondisiHariIni->filter(function ($i) {
            return $i->is_demam 
                || in_array($i->kondisi_label, ['Demam', 'Kurang Sehat', 'Rewel', 'Batuk']) 
                || in_array($i->status_penanganan, ['perlu_perhatian', 'perlu_dijemput', 'dalam_observasi']);
        })->unique('anak_id')->count();

        $anakPerluDijemput = $allKondisiHariIni->where('status_penanganan', 'perlu_dijemput')->unique('anak_id')->count();
        $anakSudahDijemput = $allKondisiHariIni->where('status_penanganan', 'sudah_dijemput')->unique('anak_id')->count();
        $anakSehatNormal = max(0, $totalAnak - $anakPerluPerhatian);

        // 6. Filter Tampilan Anak Berdasarkan Status Kondisi
        $displayAnak = $anakList;
        if ($statusFilter === 'perhatian') {
            $displayAnak = $anakList->filter(function ($anak) {
                $kondisi = $anak->kondisi_terkini;
                if (!$kondisi) return false;
                return $kondisi->is_demam 
                    || in_array($kondisi->kondisi_label, ['Demam', 'Kurang Sehat', 'Rewel', 'Batuk']) 
                    || in_array($kondisi->status_penanganan, ['perlu_perhatian', 'perlu_dijemput', 'dalam_observasi']);
            })->values();
        } elseif ($statusFilter === 'penjemputan') {
            $displayAnak = $anakList->filter(function ($anak) {
                $kondisi = $anak->kondisi_terkini;
                if (!$kondisi) return false;
                return in_array($kondisi->status_penanganan, ['perlu_dijemput', 'sudah_dijemput']);
            })->values();
        } elseif ($statusFilter === 'normal') {
            $displayAnak = $anakList->filter(function ($anak) {
                $kondisi = $anak->kondisi_terkini;
                if (!$kondisi) return true; // Belum ada keluhan dianggap normal
                return !$kondisi->is_demam && $kondisi->status_penanganan === 'normal';
            })->values();
        }

        // 7. Paginasi Card Anak (6 card per halaman, maksimal 2 kolom)
        $page = Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 6;
        $totalCards = $displayAnak->count();
        $slicedItems = $displayAnak->slice(($page - 1) * $perPage, $perPage)->values();

        $anakPaginated = new LengthAwarePaginator(
            $slicedItems,
            $totalCards,
            $perPage,
            $page,
            [
                'path'  => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        // Data pendukung
        $kelompoks = Kelompok::orderBy('nama_kelompok')->get();
        $pengasuhList = User::where('role', 'pengasuh')->orderBy('name')->get();

        return view('admin.kondisi.index', compact(
            'anakList',
            'anakPaginated',
            'allKondisiHariIni',
            'selectedDate',
            'search',
            'statusFilter',
            'kelompokFilter',
            'totalAnak',
            'totalPemeriksaan',
            'anakSehatNormal',
            'anakPerluPerhatian',
            'anakPerluDijemput',
            'anakSudahDijemput',
            'kelompoks',
            'pengasuhList'
        ));
    }

    /**
     * Catat laporan pemeriksaan kondisi anak baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anak_id'           => 'required|exists:anaks,id',
            'tanggal'           => 'required|date',
            'waktu'             => 'required|string',
            'suhu'              => 'nullable|numeric|min:34|max:43',
            'kondisi'           => 'required|string|in:Sehat,Kurang Sehat,Demam,Batuk,Rewel,Lainnya',
            'status_penanganan' => 'required|in:normal,dalam_observasi,perlu_dijemput,sudah_dijemput',
            'tindakan'          => 'nullable|string|max:1000',
            'pengasuh_id'       => 'nullable|exists:users,id',
        ]);

        $pengasuhId = $validated['pengasuh_id'] ?? auth()->id() ?? User::where('role', 'admin')->value('id') ?? 1;
        $suhu = $validated['suhu'] ?? null;
        $isDemam = $suhu && (float)$suhu >= 37.5;

        // Tindakan & catatan: gunakan input pengguna atau fallback otomatis
        $tindakan = !empty(trim($validated['tindakan'] ?? ''))
            ? trim($validated['tindakan'])
            : match($validated['kondisi']) {
                'Demam'        => 'Suhu tubuh tinggi (' . ($suhu ? $suhu . '°C' : '≥ 37.5°C') . '). Diberikan kompres air hangat di ruang UKS dan orang tua segera dihubungi untuk penjemputan.',
                'Kurang Sehat' => 'Anak tampak kurang fit atau lesu, diberikan waktu istirahat tambahan di UKS dan dipantau berkala.',
                'Batuk'        => 'Anak mengalami batuk/pilek, diberikan minum air putih hangat dan dijaga agar tidak kelelahan.',
                'Rewel'        => 'Anak rewel/menangis, ditenangkan dengan sabar oleh staf pengasuh, dipeluk, dan diajak istirahat.',
                'Lainnya'      => 'Kondisi khusus tercatat dalam pemantauan rutin daycare.',
                default        => 'Kondisi anak aktif, ceria, dan beraktivitas normal.',
            };

        $judul = "Kondisi: {$validated['kondisi']}" . ($suhu ? " ({$suhu}°C)" : "");

        AktivitasHarian::create([
            'anak_id'     => $validated['anak_id'],
            'pengasuh_id' => $pengasuhId,
            'tanggal'     => $validated['tanggal'],
            'waktu'       => $validated['waktu'],
            'kategori'    => 'kesehatan',
            'judul'       => $judul,
            'deskripsi'   => $tindakan,
            'detail'      => [
                'kondisi'           => $validated['kondisi'],
                'gejala'            => $validated['kondisi'],
                'suhu'              => $suhu ? $suhu . '°C' : '-',
                'status_penanganan' => $validated['status_penanganan'],
                'tindakan'          => $tindakan,
                'dicatat_oleh'      => User::find($pengasuhId)?->name ?? 'Admin / Pengasuh',
            ],
        ]);

        $anak = Anak::find($validated['anak_id']);
        $alertMsg = "Catatan kondisi untuk {$anak->nama_lengkap} ({$validated['kondisi']}) berhasil disimpan.";
        if ($validated['status_penanganan'] === 'perlu_dijemput') {
            $alertMsg .= " ⚠️ STATUS PERLU DIJEMPUT AKTIF: Harap segera hubungi orang tua.";
        }

        return redirect()->back()->with('success', $alertMsg);
    }

    /**
     * Update catatan kondisi anak (Edit lengkap atau pembaruan status tindak lanjut).
     */
    public function update(Request $request, $id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);

        $validated = $request->validate([
            'waktu'             => 'nullable|string',
            'suhu'              => 'nullable|numeric|min:34|max:43',
            'kondisi'           => 'nullable|string|in:Sehat,Kurang Sehat,Demam,Batuk,Rewel,Lainnya',
            'status_penanganan' => 'required|in:normal,dalam_observasi,perlu_dijemput,sudah_dijemput',
            'tindakan'          => 'nullable|string|max:1000',
            'catatan_tindakan'  => 'nullable|string|max:1000',
        ]);

        $tindakanInput = $validated['tindakan'] ?? $validated['catatan_tindakan'] ?? null;
        $suhu = $validated['suhu'] ?? null;
        $kondisi = $validated['kondisi'] ?? null;

        $detail = is_array($aktivitas->detail) ? $aktivitas->detail : (json_decode($aktivitas->detail, true) ?: []);

        if ($kondisi || $suhu) {
            $kLabel = $kondisi ?? ($detail['kondisi'] ?? 'Sehat');
            $tindakan = !empty(trim($tindakanInput ?? ''))
                ? trim($tindakanInput)
                : match($kLabel) {
                    'Demam'        => 'Suhu tubuh tinggi (' . ($suhu ? $suhu . '°C' : '≥ 37.5°C') . '). Diberikan kompres air hangat di ruang UKS dan orang tua segera dihubungi untuk penjemputan.',
                    'Kurang Sehat' => 'Anak tampak kurang fit atau lesu, diberikan waktu istirahat tambahan di UKS dan dipantau berkala.',
                    'Batuk'        => 'Anak mengalami batuk/pilek, diberikan minum air putih hangat dan dijaga agar tidak kelelahan.',
                    'Rewel'        => 'Anak rewel/menangis, ditenangkan dengan sabar oleh staf pengasuh, dipeluk, dan diajak istirahat.',
                    'Lainnya'      => 'Kondisi khusus tercatat dalam pemantauan rutin daycare.',
                    default        => 'Kondisi anak aktif, ceria, dan beraktivitas normal.',
                };

            $judul = "Kondisi: {$kLabel}" . ($suhu ? " ({$suhu}°C)" : "");

            $detail['kondisi'] = $kLabel;
            $detail['gejala'] = $kLabel;
            $detail['suhu'] = $suhu ? $suhu . '°C' : ($detail['suhu'] ?? '-');
            $detail['status_penanganan'] = $validated['status_penanganan'];
            $detail['tindakan'] = $tindakan;

            $aktivitas->waktu = $validated['waktu'] ?? $aktivitas->waktu;
            $aktivitas->judul = $judul;
            $aktivitas->deskripsi = $tindakan;
            $aktivitas->detail = $detail;
            $aktivitas->save();
        } else {
            $detail['status_penanganan'] = $validated['status_penanganan'];
            if (!empty($tindakanInput)) {
                $detail['tindakan'] = $tindakanInput;
                $aktivitas->deskripsi = $tindakanInput;
            }
            $aktivitas->detail = $detail;
            $aktivitas->save();
        }

        $anakNama = $aktivitas->anak?->nama_lengkap ?? 'Anak';
        return redirect()->back()->with('success', "Catatan kondisi untuk {$anakNama} berhasil diperbarui.");
    }

    /**
     * Hapus catatan kondisi kesehatan anak.
     */
    public function destroy($id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $aktivitas->delete();

        return redirect()->back()->with('success', 'Catatan kondisi kesehatan berhasil dihapus.');
    }
}
