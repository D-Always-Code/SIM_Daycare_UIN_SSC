<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengasuh\BangunTidurRequest;
use App\Http\Requests\Pengasuh\BulkMulaiTidurRequest;
use App\Http\Requests\Pengasuh\MulaiTidurRequest;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\Kehadiran;
use App\Models\Kelompok;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class TidurController extends Controller
{
    /**
     * Tampilkan halaman pemantauan tidur siang anak binaan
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

        // 4. Log tidur siang pada tanggal terpilih
        $allTidurHariIni = AktivitasHarian::with(['anak', 'pengasuh'])
            ->whereIn('anak_id', $anakIds)
            ->where('kategori', 'tidur')
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('waktu', 'asc')
            ->get();

        $tidakHadirMap = Kehadiran::tidakHadirMap($anakIds, $selectedDate);

        // 5. Gabungkan data tidur dengan setiap anak
        $anakList->transform(function ($anak) use ($allTidurHariIni, $tidakHadirMap) {
            $anak->status_presensi = $tidakHadirMap[$anak->id] ?? 'hadir';
            $tidur = $allTidurHariIni->firstWhere('anak_id', $anak->id);

            $anak->record_tidur = $tidur;
            if ($tidur) {
                $detail = $tidur->detail ?? [];
                $anak->jam_mulai = $detail['mulai'] ?? \Carbon\Carbon::parse($tidur->waktu)->format('H:i');
                $anak->jam_bangun = $detail['bangun'] ?? null;
                $anak->durasi = $detail['durasi'] ?? null;
                $anak->kualitas = $detail['kualitas'] ?? 'Nyenyak';
                $anak->catatan_tidur = $detail['catatan'] ?? $tidur->deskripsi;

                if (!empty($anak->jam_bangun)) {
                    $anak->status_tidur = 'selesai';
                } else {
                    $anak->status_tidur = 'sedang_tidur';
                }
            } else {
                $anak->status_tidur = 'belum';
                $anak->jam_mulai = null;
                $anak->jam_bangun = null;
                $anak->durasi = null;
                $anak->kualitas = null;
                $anak->catatan_tidur = null;
            }

            return $anak;
        });

        // 6. Hitung Metrik Operasional
        $totalAnak = $anakList->count();
        $anakSedangTidur = $anakList->where('status_tidur', 'sedang_tidur')->count();
        $anakSelesaiTidur = $anakList->where('status_tidur', 'selesai')->count();
        $anakBelumTidur = $anakList->where('status_tidur', 'belum')->count();

        // Filter status jika diminta
        $filteredAnakList = $anakList;
        if ($statusFilter && $statusFilter !== 'semua') {
            $filteredAnakList = $anakList->filter(function ($item) use ($statusFilter) {
                return $item->status_tidur === $statusFilter;
            });
        }

        // 7. Paginate anakList (setelah semua transform dan filter selesai)
        $perPage = 10;
        $currentPage = $request->get('page', 1);
        $anakPaginated = new LengthAwarePaginator(
            $filteredAnakList->forPage($currentPage, $perPage)->values(),
            $filteredAnakList->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('pengasuh.tidur.index', compact(
            'currentPengasuh',
            'kelompok',
            'anakList',
            'anakPaginated',
            'allTidurHariIni',
            'selectedDate',
            'search',
            'statusFilter',
            'totalAnak',
            'anakSedangTidur',
            'anakSelesaiTidur',
            'anakBelumTidur'
        ));
    }

    /**
     * Mulai tidur siang anak (Catat Jam Mulai)
     */
    public function mulaiTidur(MulaiTidurRequest $request)
    {
        $validated = $request->validated();
        if ($absen = Kehadiran::isTidakHadir((int) $validated['anak_id'], $validated['tanggal'])) {
            $anak = Anak::find($validated['anak_id']);
            return redirect()->back()->with('error', "Tidak dapat mencatat tidur siang karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }
        $pengasuhId = $request->user()->id;

        $existing = AktivitasHarian::where('anak_id', $validated['anak_id'])
            ->where('kategori', 'tidur')
            ->whereDate('tanggal', $validated['tanggal'])
            ->first();

        $detail = [
            'mulai'    => $validated['jam_mulai'],
            'bangun'   => null,
            'durasi'   => null,
            'kualitas' => 'Sedang Berlangsung',
            'catatan'  => $validated['catatan'] ?? 'Mulai istirahat tidur siang',
        ];

        if ($existing) {
            $existing->update([
                'waktu'       => $validated['jam_mulai'],
                'deskripsi'   => 'Mulai tidur siang pukul ' . $validated['jam_mulai'] . ' WIB',
                'detail'      => $detail,
                'pengasuh_id' => $pengasuhId,
            ]);
        } else {
            AktivitasHarian::create([
                'anak_id'     => $validated['anak_id'],
                'pengasuh_id' => $pengasuhId,
                'tanggal'     => $validated['tanggal'],
                'waktu'       => $validated['jam_mulai'],
                'kategori'    => 'tidur',
                'judul'       => 'Tidur Siang',
                'deskripsi'   => 'Mulai tidur siang pukul ' . $validated['jam_mulai'] . ' WIB',
                'detail'      => $detail,
            ]);
        }

        $anak = Anak::find($validated['anak_id']);
        return redirect()->back()->with('success', "Waktu mulai tidur siang untuk {$anak->nama_lengkap} dicatat pukul {$validated['jam_mulai']} WIB.");
    }

    /**
     * Catat anak bangun (Jam Bangun & Kalkulasi Durasi Otomatis)
     */
    public function catatBangun(BangunTidurRequest $request)
    {
        $validated = $request->validated();
        if ($absen = Kehadiran::isTidakHadir((int) $validated['anak_id'], $validated['tanggal'])) {
            $anak = Anak::find($validated['anak_id']);
            return redirect()->back()->with('error', "Tidak dapat mencatat jam bangun karena {$anak->nama_lengkap} berstatus " . ucfirst($absen->status) . ".");
        }
        $pengasuhId = $request->user()->id;

        // Kalkulasi Durasi Otomatis oleh Sistem (Sesuai PRD Bab 8 & Desain Halaman Pengasuh)
        $start = Carbon::createFromFormat('H:i', $validated['jam_mulai']);
        $end = Carbon::createFromFormat('H:i', $validated['jam_bangun']);
        
        if ($end->lessThan($start)) {
            $end->addDay(); // Antisipasi jika lewat tengah malam
        }

        $totalMinutes = $start->diffInMinutes($end);
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        $durasiStr = '';
        if ($hours > 0) {
            $durasiStr .= "{$hours} jam ";
        }
        $durasiStr .= "{$minutes} menit";

        $deskripsi = "Tidur dari {$validated['jam_mulai']} s/d {$validated['jam_bangun']} (Durasi: {$durasiStr}). Kondisi: {$validated['kualitas']}." . 
                     (!empty($validated['catatan']) ? " — Catatan: {$validated['catatan']}" : "");

        $detail = [
            'mulai'    => $validated['jam_mulai'],
            'bangun'   => $validated['jam_bangun'],
            'durasi'   => trim($durasiStr),
            'kualitas' => $validated['kualitas'],
            'catatan'  => $validated['catatan'] ?? null,
        ];

        $existing = AktivitasHarian::where('anak_id', $validated['anak_id'])
            ->where('kategori', 'tidur')
            ->whereDate('tanggal', $validated['tanggal'])
            ->first();

        if ($existing) {
            $existing->update([
                'deskripsi'   => $deskripsi,
                'detail'      => $detail,
                'pengasuh_id' => $pengasuhId,
            ]);
        } else {
            AktivitasHarian::create([
                'anak_id'     => $validated['anak_id'],
                'pengasuh_id' => $pengasuhId,
                'tanggal'     => $validated['tanggal'],
                'waktu'       => $validated['jam_mulai'],
                'kategori'    => 'tidur',
                'judul'       => 'Tidur Siang',
                'deskripsi'   => $deskripsi,
                'detail'      => $detail,
            ]);
        }

        $anak = Anak::find($validated['anak_id']);
        return redirect()->back()->with('success', "Tidur siang {$anak->nama_lengkap} selesai. Durasi otomatis terhitung: {$durasiStr}.");
    }

    /**
     * Mulai tidur serentak untuk rombongan anak yang belum tidur
     */
    public function bulkMulai(BulkMulaiTidurRequest $request)
    {
        $validated = $request->validated();
        $pengasuhId = $request->user()->id;

        $anakList = Anak::where('kelompok_id', $validated['kelompok_id'])
            ->where('status_aktif', true)
            ->get();

        $tidakHadirMap = Kehadiran::tidakHadirMap($anakList->pluck('id')->toArray(), $validated['tanggal']);
        $count = 0;
        foreach ($anakList as $anak) {
            if (isset($tidakHadirMap[$anak->id])) {
                continue;
            }
            $existing = AktivitasHarian::where('anak_id', $anak->id)
                ->where('kategori', 'tidur')
                ->whereDate('tanggal', $validated['tanggal'])
                ->first();

            if (!$existing) {
                AktivitasHarian::create([
                    'anak_id'     => $anak->id,
                    'pengasuh_id' => $pengasuhId,
                    'tanggal'     => $validated['tanggal'],
                    'waktu'       => $validated['jam_mulai'],
                    'kategori'    => 'tidur',
                    'judul'       => 'Tidur Siang',
                    'deskripsi'   => 'Mulai tidur siang serentak pukul ' . $validated['jam_mulai'] . ' WIB',
                    'detail'      => [
                        'mulai'    => $validated['jam_mulai'],
                        'bangun'   => null,
                        'durasi'   => null,
                        'kualitas' => 'Sedang Berlangsung',
                        'catatan'  => 'Mulai tidur serentak',
                    ],
                ]);
                $count++;
            }
        }

        return redirect()->back()->with('success', "Berhasil memulai tidur siang serentak untuk {$count} anak binaan.");
    }

    /**
     * Catat bangun serentak untuk anak yang sedang tidur siang
     */
    public function bulkBangun(Request $request)
    {
        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'jam_bangun' => 'required|date_format:H:i',
            'kualitas'   => 'required|in:Nyenyak,Gelisah,Mudah Terbangun,Sulit Tidur',
            'anak_ids'   => 'required|array|min:1',
            'anak_ids.*' => 'exists:anaks,id',
            'catatan'    => 'nullable|string|max:500',
        ]);

        $pengasuhId = $request->user()->id;
        $tidakHadirMap = Kehadiran::tidakHadirMap($validated['anak_ids'], $validated['tanggal']);
        $count = 0;

        foreach ($validated['anak_ids'] as $anakId) {
            if (isset($tidakHadirMap[$anakId])) {
                continue;
            }
            $existing = AktivitasHarian::where('anak_id', $anakId)
                ->where('kategori', 'tidur')
                ->whereDate('tanggal', $validated['tanggal'])
                ->first();

            if (!$existing) {
                continue;
            }

            $detail = $existing->detail ?? [];
            $jamMulai = $detail['mulai'] ?? Carbon::parse($existing->waktu)->format('H:i');

            $start = Carbon::createFromFormat('H:i', substr($jamMulai, 0, 5));
            $end = Carbon::createFromFormat('H:i', $validated['jam_bangun']);
            if ($end->lessThan($start)) {
                $end->addDay();
            }

            $totalMinutes = $start->diffInMinutes($end);
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            $durasiStr = ($hours > 0 ? "{$hours} jam " : '') . "{$minutes} menit";

            $catatan = !empty(trim($validated['catatan'] ?? ''))
                ? trim($validated['catatan'])
                : ($detail['catatan'] ?? null);

            $deskripsi = "Tidur dari {$jamMulai} s/d {$validated['jam_bangun']} (Durasi: {$durasiStr}). Kondisi: {$validated['kualitas']}."
                . (!empty($catatan) ? " — Catatan: {$catatan}" : '');

            $existing->update([
                'pengasuh_id' => $pengasuhId,
                'deskripsi'   => $deskripsi,
                'detail'      => [
                    'mulai'    => $jamMulai,
                    'bangun'   => $validated['jam_bangun'],
                    'durasi'   => trim($durasiStr),
                    'kualitas' => $validated['kualitas'],
                    'catatan'  => $catatan,
                ],
            ]);
            $count++;
        }

        return redirect()->back()->with('success', "Berhasil mencatat bangun serentak untuk {$count} anak binaan.");
    }

    /**
     * Hapus catatan tidur
     */
    public function destroy($id)
    {
        $aktivitas = AktivitasHarian::findOrFail($id);
        $aktivitas->delete();

        return redirect()->back()->with('success', 'Catatan tidur siang berhasil dihapus.');
    }
}
