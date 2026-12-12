<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengasuh\StoreKondisiRequest;
use App\Http\Requests\Pengasuh\UpdateKondisiRequest;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Kelompok;
use App\Models\Notifikasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KondisiController extends Controller
{
    /**
     * Tampilkan pemantauan kondisi kesehatan operasional & insiden anak binaan
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        // 1. Pengasuh aktif langsung dari autentikasi
        $currentPengasuh = Auth::user();

        // 2. Kelompok binaan
        $kelompok = $currentPengasuh?->kelompoks()->first()
            ?? Kelompok::where('pengasuh_utama_id', $currentPengasuh?->id)->first()
            ?? Anak::where('pengasuh_id', $currentPengasuh?->id)->first()?->kelompok;

        // 3. Daftar anak tanggung jawab langsung pengasuh ini (hanya anak yang diploting ke beliau)
        $search = $request->get('search');
        $statusFilter = $request->get('status', 'semua');

        $anakQuery = Anak::with(['kelompok', 'orangtua'])
            ->where('status_aktif', true)
            ->where('pengasuh_id', $currentPengasuh?->id);

        if ($search) {
            $anakQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%");
            });
        }

        $anakList = $anakQuery->orderBy('nama_lengkap')->get();
        $anakIds = $anakList->pluck('id')->toArray();

        $tidakHadirMap = Kehadiran::tidakHadirMap($anakIds, $selectedDate);
        $anakList->transform(function ($anak) use ($tidakHadirMap) {
            $anak->status_presensi = $tidakHadirMap[$anak->id] ?? 'hadir';
            return $anak;
        });

        // 4. Catatan kondisi kesehatan pada tanggal terpilih
        $allKondisiHariIni = AktivitasHarian::with(['anak.orangtua', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->where('kategori', 'kesehatan')
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'desc')
            ->get();

        // 5. Tambahkan atribut helper ke setiap log kondisi
        $allKondisiHariIni->transform(function ($item) {
            $detail = $item->detail ?? [];
            $suhuRaw = $detail['suhu'] ?? '36.5';
            $suhuNum = (float) filter_var($suhuRaw, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            $item->suhu_angka = $suhuNum > 0 ? $suhuNum : null;
            $item->is_demam = $item->suhu_angka && $item->suhu_angka >= 37.5;
            $item->kondisi_label = $detail['kondisi'] ?? $detail['gejala'] ?? 'Sehat';
            $item->status_penanganan = $detail['status_penanganan'] ?? ($item->is_demam ? 'perlu_perhatian' : 'normal');
            return $item;
        });

        // 6. Matriks Status Terkini per Anak
        $anakList->transform(function ($anak) use ($allKondisiHariIni) {
            $latest = $allKondisiHariIni->where('anak_id', $anak->id)->first();
            $anak->kondisi_terkini = $latest;
            return $anak;
        });

        // 7. Hitung Metrik Operasional Kesehatan
        $totalAnak = $anakList->count();
        $totalPemeriksaan = $allKondisiHariIni->count();
        
        $anakPerluPerhatian = $allKondisiHariIni->filter(function ($i) {
            return $i->is_demam || in_array($i->kondisi_label, ['Demam', 'Kurang Sehat', 'Rewel']) || in_array($i->status_penanganan, ['perlu_perhatian', 'perlu_dijemput', 'dalam_observasi']);
        })->unique('anak_id')->count();

        $anakPerluDijemput = $allKondisiHariIni->where('status_penanganan', 'perlu_dijemput')->unique('anak_id')->count();
        $anakSehatNormal = max(0, $totalAnak - $anakPerluPerhatian);

        // Filter log tampilan jika ada
        $filteredKondisi = $allKondisiHariIni;
        if ($statusFilter === 'perhatian') {
            $filteredKondisi = $allKondisiHariIni->filter(function ($i) {
                return $i->is_demam || in_array($i->kondisi_label, ['Demam', 'Kurang Sehat', 'Rewel']) || in_array($i->status_penanganan, ['perlu_perhatian', 'perlu_dijemput', 'dalam_observasi']);
            });
        } elseif ($statusFilter === 'penjemputan') {
            $filteredKondisi = $allKondisiHariIni->whereIn('status_penanganan', ['perlu_dijemput', 'sudah_dijemput']);
        } elseif ($statusFilter === 'normal') {
            $filteredKondisi = $allKondisiHariIni->filter(function ($i) {
                return !$i->is_demam && $i->status_penanganan === 'normal';
            });
        }

        // 8. Paginate anakList (setelah semua transform selesai)
        $perPage = 10;
        $currentPage = $request->get('page', 1);
        $anakPaginated = new LengthAwarePaginator(
            $anakList->forPage($currentPage, $perPage)->values(),
            $anakList->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('pengasuh.kondisi.index', compact(
            'currentPengasuh',
            'kelompok',
            'anakList',
            'anakPaginated',
            'allKondisiHariIni',
            'filteredKondisi',
            'selectedDate',
            'search',
            'statusFilter',
            'totalAnak',
            'totalPemeriksaan',
            'anakSehatNormal',
            'anakPerluPerhatian',
            'anakPerluDijemput'
        ));
    }

    /**
     * Catat kondisi kesehatan anak (Pilihan: Sehat, Kurang Sehat, Demam, Batuk, Rewel, Lainnya)
     */
    public function store(StoreKondisiRequest $request)
    {
        $validated = $request->validated();
        if ($absen = Kehadiran::isTidakHadir((int) $validated['anak_id'], $validated['tanggal'])) {
            $anak = Anak::find($validated['anak_id']);
            return redirect()->back()->with('error', "Tidak dapat mencatat kondisi kesehatan karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }
        $pengasuhId = $request->user()->id;
        $suhu = $validated['suhu'] ?? null;
        $isDemam = $suhu && (float)$suhu >= 37.5;

        // Tindakan & catatan: gunakan input pengguna jika ada, atau fallback otomatis yang informatif
        $tindakan = !empty(trim($validated['tindakan'] ?? ''))
            ? trim($validated['tindakan'])
            : match($validated['kondisi']) {
                'Demam'        => 'Suhu tubuh tinggi (' . ($suhu ? $suhu . '°C' : '≥ 37.5°C') . '). Diberikan kompres air hangat di ruang UKS dan orang tua segera dihubungi untuk penjemputan.',
                'Kurang Sehat' => 'Anak tampak kurang fit atau lesu, diberikan waktu istirahat tambahan di UKS dan dipantau berkala.',
                'Batuk'        => 'Anak mengalami batuk/pilek, diberikan minum air putih hangat dan dijaga agar tidak kelelahan.',
                'Rewel'        => 'Anak rewel/menangis, ditenangkan dengan sabar oleh pengasuh, dipeluk, dan diajak bermain santai.',
                'Lainnya'      => 'Kondisi khusus tercatat, dalam pemantauan rutin oleh pengasuh.',
                default        => 'Kondisi anak aktif, ceria, dan beraktivitas bermain normal.',
            };

        // Buat judul otomatis yang informatif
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
                'dicatat_oleh'      => User::find($pengasuhId)?->name ?? 'Pengasuh',
            ],
        ]);

        $anak = Anak::find($validated['anak_id']);
        $alertMsg = "Catatan kondisi untuk {$anak->nama_lengkap} ({$validated['kondisi']}) berhasil disimpan.";
        if ($validated['status_penanganan'] === 'perlu_dijemput') {
            $alertMsg .= " ⚠️ STATUS PERLU DIJEMPUT AKTIF: Harap segera hubungi orang tua.";
        }

        if ($validated['kondisi'] !== 'Sehat' || $validated['status_penanganan'] === 'perlu_dijemput' || $isDemam) {
            if ($anak?->user_id) {
                $isDarurat = $validated['status_penanganan'] === 'perlu_dijemput' || $validated['kondisi'] === 'Demam' || $isDemam;
                Notifikasi::kirim(
                    $anak->user_id,
                    $isDarurat ? "Perhatian Kondisi {$anak->nama_lengkap}" : "Info Kondisi {$anak->nama_lengkap}",
                    "Kondisi dicatat: {$validated['kondisi']}" . ($suhu ? " (Suhu: {$suhu}°C)" : '') . ". {$tindakan}",
                    'kondisi',
                    $isDarurat ? 'danger' : 'warning',
                    route('orangtua.kondisi.index')
                );
            }
            if ($validated['status_penanganan'] === 'perlu_dijemput') {
                Notifikasi::kirimKeRole(
                    'admin',
                    'Kondisi Darurat Anak',
                    "{$anak->nama_lengkap} ({$validated['kondisi']}) membutuhkan penjemputan segera.",
                    'darurat',
                    'danger',
                    route('admin.kondisi.index')
                );
            }
        }

        return redirect()->back()->with('success', $alertMsg);
    }

    /**
     * Catat kondisi kesehatan serentak (default sehat/normal, bisa edit per anak jika ada kasus khusus)
     */
    public function storeBatch(Request $request)
    {
        $validated = $request->validate([
            'tanggal'           => 'required|date',
            'waktu'             => 'required|string|max:10',
            'suhu'              => 'nullable|numeric|min:34|max:43',
            'kondisi'           => 'required|in:Sehat,Kurang Sehat,Demam,Batuk,Rewel,Lainnya',
            'status_penanganan' => 'required|in:normal,dalam_observasi,perlu_dijemput,sudah_dijemput',
            'tindakan'          => 'nullable|string|max:500',
            'anak_ids'          => 'required|array|min:1',
            'anak_ids.*'        => 'exists:anaks,id',
        ]);

        $pengasuhId = $request->user()->id;
        $pengasuhName = User::find($pengasuhId)?->name ?? 'Pengasuh';
        $suhu = $validated['suhu'] ?? null;

        $tindakan = !empty(trim($validated['tindakan'] ?? ''))
            ? trim($validated['tindakan'])
            : match ($validated['kondisi']) {
                'Demam'        => 'Suhu tubuh tinggi (' . ($suhu ? $suhu . '°C' : '≥ 37.5°C') . '). Diberikan kompres air hangat di UKS.',
                'Kurang Sehat' => 'Anak tampak kurang fit, diberikan istirahat tambahan dan dipantau berkala.',
                'Batuk'        => 'Anak mengalami batuk/pilek, diberikan minum air putih hangat.',
                'Rewel'        => 'Anak rewel, ditenangkan oleh pengasuh.',
                'Lainnya'      => 'Kondisi khusus tercatat, dalam pemantauan rutin.',
                default        => 'Kondisi anak aktif, ceria, dan beraktivitas bermain normal.',
            };

        $judul = "Kondisi: {$validated['kondisi']}" . ($suhu ? " ({$suhu}°C)" : '');
        $tidakHadirMap = Kehadiran::tidakHadirMap($validated['anak_ids'], $validated['tanggal']);
        $count = 0;

        foreach ($validated['anak_ids'] as $anakId) {
            if (isset($tidakHadirMap[$anakId])) {
                continue;
            }
            $detail = [
                'kondisi'           => $validated['kondisi'],
                'gejala'            => $validated['kondisi'],
                'suhu'              => $suhu ? $suhu . '°C' : '-',
                'status_penanganan' => $validated['status_penanganan'],
                'tindakan'          => $tindakan,
                'dicatat_oleh'      => $pengasuhName,
            ];

            $existing = AktivitasHarian::where('anak_id', $anakId)
                ->where('kategori', 'kesehatan')
                ->whereDate('tanggal', $validated['tanggal'])
                ->first();

            if ($existing) {
                $existing->update([
                    'pengasuh_id' => $pengasuhId,
                    'waktu'       => $validated['waktu'],
                    'judul'       => $judul,
                    'deskripsi'   => $tindakan,
                    'detail'      => $detail,
                ]);
            } else {
                AktivitasHarian::create([
                    'anak_id'     => $anakId,
                    'pengasuh_id' => $pengasuhId,
                    'tanggal'     => $validated['tanggal'],
                    'waktu'       => $validated['waktu'],
                    'kategori'    => 'kesehatan',
                    'judul'       => $judul,
                    'deskripsi'   => $tindakan,
                    'detail'      => $detail,
                ]);
            }
            $count++;
        }

        return redirect()->back()->with('success', "Berhasil mencatat kondisi \"{$validated['kondisi']}\" serentak untuk {$count} anak binaan.");
    }

    /**
     * Update catatan kondisi anak (Edit lengkap atau pembaruan status tindak lanjut)
     */
    public function update(UpdateKondisiRequest $request, $id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $validated = $request->validated();

        // Jika form edit lengkap kondisi anak (memiliki field 'kondisi' atau 'suhu')
        if ($request->has('kondisi') || $request->has('suhu')) {
            $suhu = $validated['suhu'] ?? null;
            $tindakan = !empty(trim($validated['tindakan'] ?? ''))
                ? trim($validated['tindakan'])
                : match($validated['kondisi'] ?? 'Sehat') {
                    'Demam'        => 'Suhu tubuh tinggi (' . ($suhu ? $suhu . '°C' : '≥ 37.5°C') . '). Diberikan kompres air hangat di ruang UKS dan orang tua segera dihubungi untuk penjemputan.',
                    'Kurang Sehat' => 'Anak tampak kurang fit atau lesu, diberikan waktu istirahat tambahan di UKS dan dipantau berkala.',
                    'Batuk'        => 'Anak mengalami batuk/pilek, diberikan minum air putih hangat dan dijaga agar tidak kelelahan.',
                    'Rewel'        => 'Anak rewel/menangis, ditenangkan dengan sabar oleh pengasuh, dipeluk, dan diajak bermain santai.',
                    'Lainnya'      => 'Kondisi khusus tercatat, dalam pemantauan rutin oleh pengasuh.',
                    default        => 'Kondisi anak aktif, ceria, dan beraktivitas bermain normal.',
                };

            $judul = "Kondisi: {$validated['kondisi']}" . ($suhu ? " ({$suhu}°C)" : "");

            $detail = $aktivitas->detail ?? [];
            $kondisiLama = $detail['kondisi'] ?? 'Sehat';
            $penangananLama = $detail['status_penanganan'] ?? 'normal';
            $suhuLama = $detail['suhu'] ?? '-';
            $detail['kondisi'] = $validated['kondisi'] ?? ($detail['kondisi'] ?? 'Sehat');
            $detail['gejala'] = $detail['kondisi'];
            $detail['suhu'] = $suhu ? $suhu . '°C' : ($detail['suhu'] ?? '-');
            $detail['status_penanganan'] = $validated['status_penanganan'];
            $detail['tindakan'] = $tindakan;

            $aktivitas->waktu = $validated['waktu'] ?? $aktivitas->waktu;
            $aktivitas->judul = $judul;
            $aktivitas->deskripsi = $tindakan;
            $aktivitas->detail = $detail;
            $aktivitas->save();

            $anakNama = $aktivitas->anak?->nama_lengkap ?? 'Anak';
            $kondisiVal = $validated['kondisi'] ?? 'Sehat';
            $isDemamUpd = $suhu && (float)$suhu >= 37.5;
            $suhuLamaNum = (float) filter_var($suhuLama, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $suhuBaruNum = (float) filter_var($detail['suhu'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $adaPerubahanMedis = $kondisiVal !== $kondisiLama
                || $validated['status_penanganan'] !== $penangananLama
                || abs($suhuBaruNum - $suhuLamaNum) >= 0.05;

            if ($adaPerubahanMedis) {
                if ($kondisiVal !== 'Sehat' || $validated['status_penanganan'] === 'perlu_dijemput' || $isDemamUpd) {
                    if ($aktivitas->anak?->user_id) {
                        $isDarurat = $validated['status_penanganan'] === 'perlu_dijemput' || $kondisiVal === 'Demam' || $isDemamUpd;
                        Notifikasi::kirim(
                            $aktivitas->anak->user_id,
                            $isDarurat ? "Perhatian Kondisi {$anakNama}" : "Update Kondisi {$anakNama}",
                            "Kondisi diperbarui: {$kondisiVal}" . ($suhu ? " (Suhu: {$suhu}°C)" : '') . ". {$tindakan}",
                            'kondisi',
                            $isDarurat ? 'danger' : 'warning',
                            route('orangtua.kondisi.index')
                        );
                    }
                    if ($validated['status_penanganan'] === 'perlu_dijemput') {
                        Notifikasi::kirimKeRole(
                            'admin',
                            'Kondisi Darurat Anak',
                            "{$anakNama} ({$kondisiVal}) membutuhkan penjemputan segera.",
                            'darurat',
                            'danger',
                            route('admin.kondisi.index')
                        );
                    }
                } elseif (($kondisiLama !== 'Sehat' || $penangananLama !== 'normal') && $aktivitas->anak?->user_id) {
                    Notifikasi::kirim(
                        $aktivitas->anak->user_id,
                        "Kondisi {$anakNama} Membaik (Sehat)",
                        "Pembaruan kondisi terkini: {$kondisiVal}" . ($suhu ? " (Suhu: {$suhu}°C)" : '') . ". {$tindakan}",
                        'kondisi',
                        'success',
                        route('orangtua.kondisi.index')
                    );
                }
            }
            return redirect()->back()->with('success', "Catatan kondisi untuk {$anakNama} berhasil diperbarui.");
        }

        // Jalur pembaruan cepat tindak lanjut
        $detail = $aktivitas->detail ?? [];
        $detail['status_penanganan'] = $validated['status_penanganan'];

        if (!empty($request->catatan_tambahan)) {
            $detail['tindakan'] = ($detail['tindakan'] ?? '') . ' | ' . Carbon::now()->format('H:i') . ': ' . $request->catatan_tambahan;
            $aktivitas->deskripsi = ($aktivitas->deskripsi ?? '') . ' | ' . Carbon::now()->format('H:i') . ': ' . $request->catatan_tambahan;
        }

        $aktivitas->detail = $detail;
        $aktivitas->save();

        return redirect()->back()->with('success', 'Status tindak lanjut penanganan anak berhasil diperbarui.');
    }

    /**
     * Hapus catatan kondisi
     */
    public function destroy($id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $aktivitas->delete();

        return redirect()->back()->with('success', 'Catatan kondisi anak berhasil dihapus.');
    }
}
