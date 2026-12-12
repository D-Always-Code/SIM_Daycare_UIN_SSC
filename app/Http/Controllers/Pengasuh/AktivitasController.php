<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengasuh\StoreAktivitasRequest;
use App\Http\Requests\Pengasuh\UploadFotoAktivitasRequest;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\JadwalPembelajaran;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\TopikPembelajaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AktivitasController extends Controller
{
    /**
     * Tampilkan halaman Aktivitas & Dokumentasi Foto Harian Anak Binaan Pengasuh
     */
    public function index(Request $request)
    {
        $selectedDate = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        // 1. Pengasuh aktif langsung dari autentikasi
        $currentPengasuh = Auth::user();

        // 2. Kelompok binaan pengasuh
        $kelompok = $currentPengasuh?->kelompoks()->first()
            ?? Kelompok::where('pengasuh_utama_id', $currentPengasuh?->id)->first()
            ?? Anak::where('pengasuh_id', $currentPengasuh?->id)->first()?->kelompok;

        // 3. Daftar anak tanggung jawab langsung pengasuh ini (hanya anak yang diploting ke beliau)
        $search = $request->get('search');

        $anakQuery = Anak::with(['kelompok'])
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

        // 4. Semua aktivitas harian anak binaan pada tanggal terpilih (urut waktu kronologis naik)
        $allAktivitasHariIni = AktivitasHarian::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'asc')
            ->get();

        // 5. Hitung target 2 Foto / Hari per anak binaan
        $anakList->transform(function ($anak) use ($allAktivitasHariIni) {
            $anakAktivitas = $allAktivitasHariIni->where('anak_id', $anak->id);
            $fotoList = $anakAktivitas->whereNotNull('foto_url');

            $anak->foto_count = $fotoList->count();
            $anak->foto_items = $fotoList;

            // Status Target 2 Foto (PRD BR-07)
            if ($anak->foto_count >= 2) {
                $anak->status_foto = 'lengkap';
            } elseif ($anak->foto_count == 1) {
                $anak->status_foto = 'kurang';
            } else {
                $anak->status_foto = 'belum';
            }

            return $anak;
        });

        // 6. Pisahkan aktivitas riil dari dokumentasi foto bebas
        // Foto bebas hanya dicatat untuk slot target 2 foto harian, tidak dijadikan entri riwayat pada card timeline aktivitas anak
        $realAktivitasHariIni = $allAktivitasHariIni->filter(function ($item) {
            $detail = is_array($item->detail) ? $item->detail : (json_decode($item->detail, true) ?: []);
            $tipe = $detail['tipe'] ?? null;
            $isFotoDokumentasi = in_array($tipe, ['foto_bebas', 'foto_dokumentasi_bebas'])
                || !empty($detail['is_dokumentasi_foto'])
                || $item->judul === 'Dokumentasi Foto';
            return !$isFotoDokumentasi;
        });

        // Gabungkan riwayat kehadiran (Check-in & Pulang) ke dalam timeline aktivitas
        $tidakHadirMap = Kehadiran::tidakHadirMap($anakIds, $selectedDate);
        $kehadiranEvents = Kehadiran::toTimelineEvents($anakIds, $selectedDate);
        $realAktivitasHariIni = $realAktivitasHariIni
            ->concat($kehadiranEvents)
            ->filter(fn ($item) => !isset($tidakHadirMap[$item->anak_id]) || $item->kategori === 'kehadiran')
            ->sortBy(fn ($item) => Carbon::parse($item->waktu)->format('H:i'))
            ->values();

        // Hitung total kegiatan nyata per anak binaan
        $anakList->transform(function ($anak) use ($realAktivitasHariIni, $tidakHadirMap) {
            $anak->total_kegiatan = $realAktivitasHariIni->where('anak_id', $anak->id)->count();
            $anak->status_presensi = $tidakHadirMap[$anak->id] ?? 'hadir';
            return $anak;
        });

        // 7. Ringkasan Metrik
        $totalAnak = $anakList->count();
        $totalFotoHariIni = $allAktivitasHariIni->whereNotNull('foto_url')->count();
        $anakLengkapFoto = $anakList->where('status_foto', 'lengkap')->count();
        $anakBelumLengkapFoto = $totalAnak - $anakLengkapFoto;
        $totalLogKegiatan = $realAktivitasHariIni->count();

        // 8. Filter Kategori Aktivitas untuk Feed Log di bawah
        $kategoriFilter = $request->get('kategori', 'semua');
        $anakFilter = $request->get('anak_id');

        $filteredAktivitas = $realAktivitasHariIni;
        if ($kategoriFilter && $kategoriFilter !== 'semua') {
            $filteredAktivitas = $filteredAktivitas->where('kategori', $kategoriFilter);
        }
        if ($anakFilter) {
            $filteredAktivitas = $filteredAktivitas->where('anak_id', $anakFilter);
        }

        // Count per kategori (hanya aktivitas nyata, bukan foto bebas)
        $countSemua = $realAktivitasHariIni->count();
        $countKehadiran = $realAktivitasHariIni->where('kategori', 'kehadiran')->count();
        $countAktivitas = $realAktivitasHariIni->where('kategori', 'aktivitas')->count();
        $countMakan = $realAktivitasHariIni->where('kategori', 'makan')->count();
        $countTidur = $realAktivitasHariIni->where('kategori', 'tidur')->count();
        $countKesehatan = $realAktivitasHariIni->where('kategori', 'kesehatan')->count();

        // 9. Kelompokkan aktivitas riil per anak berdasarkan urutan waktu
        $aktivitasPerAnak = $filteredAktivitas->groupBy('anak_id');

        // 9. Paginasi Kartu Anak (1 Card = 1 Anak, memuat seluruh aktivitas vertikal berurut waktu)
        $displayAnak = $anakList;
        if ($anakFilter) {
            $displayAnak = $displayAnak->where('id', $anakFilter)->values();
        }

        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page') ?: 1;
        $perPage = 6;
        $totalAnakCards = $displayAnak->count();
        $paginatedAnakItems = $displayAnak->slice(($page - 1) * $perPage, $perPage)->values();

        $paginatedAnakCards = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedAnakItems,
            $totalAnakCards,
            $perPage,
            $page,
            [
                'path'  => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        // 10. Jadwal & Topik Pembelajaran Hari Ini (Siklus Mingguan dari Admin)
        $hariIni = JadwalPembelajaran::getHariFromCarbon($selectedDate);
        $kelompokId = $kelompok?->id;
        $topikAktif = TopikPembelajaran::getAktif();
        $jadwalHariIni = JadwalPembelajaran::with('topik')
            ->where('hari', $hariIni)
            ->where(function ($q) use ($kelompokId) {
                $q->whereNull('kelompok_id');
                if ($kelompokId) {
                    $q->orWhere('kelompok_id', $kelompokId);
                }
            })
            ->orderByRaw('kelompok_id IS NULL ASC')
            ->latest('id')
            ->first();

        return view('pengasuh.aktivitas.index', compact(
            'currentPengasuh',
            'kelompok',
            'anakList',
            'allAktivitasHariIni',
            'filteredAktivitas',
            'aktivitasPerAnak',
            'paginatedAnakCards',
            'selectedDate',
            'search',
            'kategoriFilter',
            'anakFilter',
            'totalAnak',
            'totalFotoHariIni',
            'anakLengkapFoto',
            'anakBelumLengkapFoto',
            'totalLogKegiatan',
            'countSemua',
            'countKehadiran',
            'countAktivitas',
            'countMakan',
            'countTidur',
            'countKesehatan',
            'topikAktif',
            'jadwalHariIni'
        ));
    }

    /**
     * Terapkan kegiatan pembelajaran hari ini secara serentak ke banyak anak binaan
     */
    public function storeBatch(Request $request)
    {
        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'waktu'      => 'required|date_format:H:i|after_or_equal:10:00',
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'required|string|max:1000',
            'topik_nama' => 'nullable|string|max:255',
            'anak_ids'   => 'required|array|min:1',
            'anak_ids.*' => 'exists:anaks,id',
        ], [
            'waktu.after_or_equal' => 'Waktu aktivitas dimulai dari jam 10:00 pagi.',
        ]);

        $pengasuhId = $request->user()->id;
        $tidakHadirMap = Kehadiran::tidakHadirMap($validated['anak_ids'], $validated['tanggal']);
        $count = 0;

        foreach ($validated['anak_ids'] as $anakId) {
            if (isset($tidakHadirMap[$anakId])) {
                continue;
            }
            $existing = AktivitasHarian::where('anak_id', $anakId)
                ->where('kategori', 'aktivitas')
                ->whereDate('tanggal', $validated['tanggal'])
                ->where('judul', $validated['judul'])
                ->first();

            $detail = [
                'tipe'  => 'pembelajaran',
                'topik' => $validated['topik_nama'] ?? null,
            ];

            if ($existing) {
                $existing->update([
                    'waktu'     => $validated['waktu'],
                    'deskripsi' => $validated['deskripsi'],
                    'detail'    => array_merge($existing->detail ?? [], $detail),
                ]);
            } else {
                AktivitasHarian::create([
                    'anak_id'     => $anakId,
                    'pengasuh_id' => $pengasuhId,
                    'tanggal'     => $validated['tanggal'],
                    'waktu'       => $validated['waktu'],
                    'kategori'    => 'aktivitas',
                    'judul'       => $validated['judul'],
                    'deskripsi'   => $validated['deskripsi'],
                    'detail'      => $detail,
                ]);
            }
            $count++;
        }

        return redirect()->back()->with('success', "Berhasil menerapkan kegiatan \"{$validated['judul']}\" serentak untuk {$count} anak binaan.");
    }

    /**
     * Catat aktivitas baru & dokumentasi foto anak
     */
    public function store(StoreAktivitasRequest $request)
    {
        $validated = $request->validated();
        if ($absen = Kehadiran::isTidakHadir((int) $validated['anak_id'], $validated['tanggal'])) {
            $anak = Anak::find($validated['anak_id']);
            return redirect()->back()->with('error', "Tidak dapat mencatat aktivitas karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }
        $pengasuhId = $request->user()->id;

        $kategori = $validated['kategori'] ?? 'aktivitas';

        $fotoUrl = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = $file->hashName();
            $destinationPath = public_path('uploads/aktivitas');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $fotoUrl = 'uploads/aktivitas/' . $filename;
        }

        AktivitasHarian::create([
            'anak_id'     => $validated['anak_id'],
            'pengasuh_id' => $pengasuhId,
            'tanggal'     => $validated['tanggal'],
            'waktu'       => $validated['waktu'] ?? Carbon::now()->format('H:i'),
            'kategori'    => $kategori,
            'judul'       => $validated['judul'],
            'deskripsi'   => $validated['deskripsi'],
            'foto_url'    => $fotoUrl,
            'detail'      => [
                'dicatat_oleh' => $request->user()->name,
                'lampiran_foto' => (bool)$fotoUrl,
            ],
        ]);

        $anak = Anak::find($validated['anak_id']);
        return redirect()->back()->with('success', "Aktivitas edukasi untuk {$anak->nama_lengkap} berhasil dicatat.");
    }

    /**
     * Perbarui catatan aktivitas edukasi
     */
    public function update(Request $request, $id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $this->authorizePengasuhAccess($aktivitas);

        $validated = $request->validate([
            'waktu'     => 'required|date_format:H:i|after_or_equal:10:00',
            'judul'     => 'required|string|max:150',
            'deskripsi' => 'required|string|max:1000',
        ], [
            'waktu.after_or_equal' => 'Waktu aktivitas dimulai dari jam 10:00 pagi.',
        ]);

        $aktivitas->update([
            'waktu'     => $validated['waktu'],
            'judul'     => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
        ]);

        return redirect()->back()->with('success', 'Catatan aktivitas edukasi berhasil diperbarui.');
    }

    /**
     * Upload dokumentasi foto bebas per anak (Grid Target Foto)
     */
    public function uploadFoto(UploadFotoAktivitasRequest $request)
    {
        $validated = $request->validated();
        if ($absen = Kehadiran::isTidakHadir((int) $validated['anak_id'], $validated['tanggal'])) {
            $anak = Anak::find($validated['anak_id']);
            return redirect()->back()->with('error', "Tidak dapat mengunggah foto karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }
        $pengasuhId = $request->user()->id;

        $file = $request->file('foto');
        $filename = $file->hashName();
        $destinationPath = public_path('uploads/aktivitas');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        $file->move($destinationPath, $filename);
        $fotoUrl = 'uploads/aktivitas/' . $filename;

        $judul = !empty($validated['keterangan']) ? $validated['keterangan'] : 'Dokumentasi Foto';
        $deskripsi = !empty($validated['keterangan']) ? "Foto: {$validated['keterangan']}" : 'Dokumentasi foto kegiatan anak di daycare.';

        AktivitasHarian::create([
            'anak_id'     => $validated['anak_id'],
            'pengasuh_id' => $pengasuhId,
            'tanggal'     => $validated['tanggal'],
            'waktu'       => $validated['waktu'] ?? Carbon::now()->format('H:i'),
            'kategori'    => 'aktivitas',
            'judul'       => $judul,
            'deskripsi'   => $deskripsi,
            'foto_url'    => $fotoUrl,
            'detail'      => [
                'dicatat_oleh' => $request->user()->name,
                'lampiran_foto' => true,
                'tipe' => 'foto_bebas',
                'is_dokumentasi_foto' => true,
            ],
        ]);

        $anak = Anak::find($validated['anak_id']);
        return redirect()->back()->with('success', "Foto dokumentasi untuk {$anak->nama_lengkap} berhasil diunggah!");
    }

    /**
     * Hapus catatan aktivitas
     */
    public function destroy($id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $this->authorizePengasuhAccess($aktivitas);

        if ($aktivitas->foto_url && file_exists(public_path($aktivitas->foto_url))) {
            @unlink(public_path($aktivitas->foto_url));
        }

        $aktivitas->delete();
        return redirect()->back()->with('success', 'Catatan aktivitas berhasil dihapus.');
    }

    /**
     * Pastikan pengasuh memiliki wewenang atas anak / aktivitas terkait
     */
    protected function authorizePengasuhAccess(AktivitasHarian $aktivitas): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(401);
        }

        // Pengasuh yang mencatat langsung diizinkan
        if ($aktivitas->pengasuh_id === $user->id) {
            return;
        }

        // Cek apakah anak berada dalam tanggung jawab asuh langsung atau kelompoknya
        $isAssigned = Anak::where('id', $aktivitas->anak_id)
            ->where(function ($q) use ($user) {
                $q->where('pengasuh_id', $user->id)
                  ->orWhereHas('kelompok', function ($kq) use ($user) {
                      $kq->where('pengasuh_utama_id', $user->id)
                         ->orWhereHas('pengasuhs', fn($pq) => $pq->where('users.id', $user->id));
                  });
            })
            ->exists();

        if (!$isAssigned) {
            abort(403, 'Anda tidak berwenang mengelola catatan aktivitas anak dari kelompok lain.');
        }
    }
}
