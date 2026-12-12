<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPembelajaran;
use App\Models\Kelompok;
use App\Models\TopikPembelajaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembelajaranController extends Controller
{
    public function index(Request $request)
    {
        $daftarHari = JadwalPembelajaran::daftarHari();
        $activeTab  = in_array($request->get('tab'), ['jadwal', 'topik']) ? $request->get('tab') : 'jadwal';

        $defaultHari = JadwalPembelajaran::getHariFromCarbon(Carbon::today());
        $activeHari  = $request->get('hari', $defaultHari);
        if (!array_key_exists($activeHari, $daftarHari)) {
            $activeHari = 'senin';
        }

        $kelompoks = Kelompok::orderBy('nama_kelompok')->get();

        // Topik Pembelajaran (Semester 1 & 2)
        $allTopik   = TopikPembelajaran::orderBy('semester')->orderBy('urutan')->orderBy('id')->get();
        $topikSmt1  = $allTopik->where('semester', 1)->values();
        $topikSmt2  = $allTopik->where('semester', 2)->values();
        $topikAktif = $allTopik->firstWhere('is_aktif', true);

        // Semua Jadwal Pembelajaran Mingguan (Senin - Jumat) dikelompokkan per hari
        $allJadwal = JadwalPembelajaran::with(['topik', 'kelompok'])
            ->whereIn('hari', array_keys($daftarHari))
            ->orderBy('waktu')
            ->get();

        $jadwalsByHari = $allJadwal->groupBy('hari');
        $totalJadwalMingguan = $allJadwal->count();
        $hariTerjadwalCount = $jadwalsByHari->count();

        return view('admin.pembelajaran.index', compact(
            'daftarHari',
            'activeTab',
            'activeHari',
            'kelompoks',
            'allTopik',
            'topikSmt1',
            'topikSmt2',
            'topikAktif',
            'jadwalsByHari',
            'totalJadwalMingguan',
            'hariTerjadwalCount'
        ));
    }

    public function storeJadwal(Request $request)
    {
        $validated = $request->validate([
            'hari'                  => 'required|in:senin,selasa,rabu,kamis,jumat',
            'topik_pembelajaran_id' => 'nullable|exists:topik_pembelajarans,id',
            'kelompok_id'           => 'nullable|exists:kelompoks,id',
            'waktu'                 => 'required|date_format:H:i|after_or_equal:10:00',
            'nama_kegiatan'         => 'required|string|max:255',
            'deskripsi'             => 'nullable|string|max:500',
        ], [
            'waktu.after_or_equal' => 'Waktu aktivitas pembelajaran dimulai dari jam 10:00 pagi.',
        ]);

        $validated['created_by'] = Auth::id();
        JadwalPembelajaran::create($validated);

        $hariLabel = JadwalPembelajaran::daftarHari()[$validated['hari']] ?? ucfirst($validated['hari']);

        return redirect()
            ->route('admin.pembelajaran.index', ['tab' => 'jadwal', 'hari' => $validated['hari']])
            ->with('success', "Kegiatan pembelajaran hari {$hariLabel} berhasil ditambahkan.");
    }

    public function updateJadwal(Request $request, JadwalPembelajaran $jadwalPembelajaran)
    {
        $validated = $request->validate([
            'hari'                  => 'required|in:senin,selasa,rabu,kamis,jumat',
            'topik_pembelajaran_id' => 'nullable|exists:topik_pembelajarans,id',
            'kelompok_id'           => 'nullable|exists:kelompoks,id',
            'waktu'                 => 'required|date_format:H:i|after_or_equal:10:00',
            'nama_kegiatan'         => 'required|string|max:255',
            'deskripsi'             => 'nullable|string|max:500',
        ], [
            'waktu.after_or_equal' => 'Waktu aktivitas pembelajaran dimulai dari jam 10:00 pagi.',
        ]);

        $jadwalPembelajaran->update($validated);

        return redirect()
            ->route('admin.pembelajaran.index', ['tab' => 'jadwal', 'hari' => $validated['hari']])
            ->with('success', 'Jadwal pembelajaran berhasil diperbarui.');
    }

    public function destroyJadwal(JadwalPembelajaran $jadwalPembelajaran)
    {
        $hari = $jadwalPembelajaran->hari;
        $jadwalPembelajaran->delete();

        return redirect()
            ->route('admin.pembelajaran.index', ['tab' => 'jadwal', 'hari' => $hari])
            ->with('success', 'Jadwal pembelajaran berhasil dihapus.');
    }

    public function storeTopik(Request $request)
    {
        $validated = $request->validate([
            'semester'   => 'required|in:1,2',
            'urutan'     => 'required|integer|min:1|max:10',
            'nama_topik' => 'required|string|max:255',
            'is_aktif'   => 'nullable|boolean',
        ]);

        $isAktif = !empty($validated['is_aktif']);
        if ($isAktif) {
            TopikPembelajaran::where('is_aktif', true)->update(['is_aktif' => false]);
        }

        TopikPembelajaran::create([
            'semester'   => (int) $validated['semester'],
            'urutan'     => (int) $validated['urutan'],
            'nama_topik' => $validated['nama_topik'],
            'is_aktif'   => $isAktif,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.pembelajaran.index', ['tab' => 'topik'])
            ->with('success', "Topik Semester {$validated['semester']} berhasil ditambahkan.");
    }

    public function updateTopik(Request $request, TopikPembelajaran $topikPembelajaran)
    {
        $validated = $request->validate([
            'semester'   => 'required|in:1,2',
            'urutan'     => 'required|integer|min:1|max:10',
            'nama_topik' => 'required|string|max:255',
        ]);

        $topikPembelajaran->update([
            'semester'   => (int) $validated['semester'],
            'urutan'     => (int) $validated['urutan'],
            'nama_topik' => $validated['nama_topik'],
        ]);

        return redirect()
            ->route('admin.pembelajaran.index', ['tab' => 'topik'])
            ->with('success', 'Topik pembelajaran berhasil diperbarui.');
    }

    public function aktifkanTopik(TopikPembelajaran $topikPembelajaran)
    {
        if ($topikPembelajaran->is_aktif) {
            $topikPembelajaran->update(['is_aktif' => false]);

            return redirect()
                ->route('admin.pembelajaran.index', ['tab' => 'topik'])
                ->with('success', "Topik \"{$topikPembelajaran->nama_topik}\" berhasil dinonaktifkan.");
        }

        TopikPembelajaran::where('is_aktif', true)->update(['is_aktif' => false]);
        $topikPembelajaran->update(['is_aktif' => true]);

        return redirect()
            ->route('admin.pembelajaran.index', ['tab' => 'topik'])
            ->with('success', "Topik \"{$topikPembelajaran->nama_topik}\" (Semester {$topikPembelajaran->semester}) sekarang aktif.");
    }

    public function destroyTopik(TopikPembelajaran $topikPembelajaran)
    {
        $topikPembelajaran->delete();

        return redirect()
            ->route('admin.pembelajaran.index', ['tab' => 'topik'])
            ->with('success', 'Topik pembelajaran berhasil dihapus.');
    }
}
