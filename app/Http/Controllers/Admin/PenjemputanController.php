<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasHarian;
use App\Models\Anak;
use App\Models\PenjemputResmi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenjemputanController extends Controller
{
    /**
     * Tampilkan data master penjemput resmi dikelompokkan per anak.
     */
    public function index(Request $request)
    {
        $query = Anak::with([
            'kelompok',
            'orangtua',
            'penjemputResmis' => function ($q) {
                $q->orderBy('created_at', 'asc');
            }
        ])->where('status_aktif', true);

        if ($request->filled('anak_id')) {
            $query->where('id', $request->anak_id);
        }

        if ($request->filled('kelompok_id')) {
            $query->where('kelompok_id', $request->kelompok_id);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nama_panggilan', 'like', "%{$q}%")
                    ->orWhereHas('orangtua', function ($ortuQ) use ($q) {
                        $ortuQ->where('name', 'like', "%{$q}%");
                    })
                    ->orWhereHas('penjemputResmis', function ($pQ) use ($q) {
                        $pQ->where('nama_penjemput', 'like', "%{$q}%")
                           ->orWhere('hubungan', 'like', "%{$q}%")
                           ->orWhere('no_telepon', 'like', "%{$q}%");
                    });
            });
        }

        $anaks = $query->orderBy('nama_lengkap')->paginate(9)->withQueryString();
        
        $totalAnak = Anak::where('status_aktif', true)->count();
        $totalPenjemput = PenjemputResmi::count();
        $totalAktif = PenjemputResmi::where('status_aktif', true)->count();
        $allAnaksForSelect = Anak::where('status_aktif', true)->orderBy('nama_lengkap')->get();
        $kelompoks = \App\Models\Kelompok::orderBy('nama_kelompok')->get();

        // Anak dengan kondisi medis darurat 'perlu_dijemput' hari ini
        $anakDaruratList = AktivitasHarian::with(['anak.orangtua', 'anak.penjemputResmis'])
            ->whereDate('tanggal', Carbon::today())
            ->where('kategori', 'kesehatan')
            ->orderBy('id', 'desc')
            ->get()
            ->unique('anak_id')
            ->filter(fn($item) => ($item->detail['status_penanganan'] ?? '') === 'perlu_dijemput' && $item->anak)
            ->values();

        return view('admin.penjemputan.index', compact(
            'anaks',
            'totalAnak',
            'totalPenjemput',
            'totalAktif',
            'allAnaksForSelect',
            'kelompoks',
            'anakDaruratList'
        ));
    }

    /**
     * Daftarkan penjemput resmi baru untuk anak.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anak_id'        => 'required|exists:anaks,id',
            'nama_penjemput' => 'required|string|max:150',
            'hubungan'       => 'required|string|max:100',
            'no_telepon'     => 'required|string|max:20',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'status_aktif'   => 'nullable|boolean',
        ]);

        $fotoUrl = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = $file->hashName();
            $destinationPath = public_path('uploads/penjemput');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $fotoUrl = 'uploads/penjemput/' . $filename;
        }

        PenjemputResmi::create([
            'anak_id'        => $validated['anak_id'],
            'nama_penjemput' => $validated['nama_penjemput'],
            'hubungan'       => $validated['hubungan'],
            'no_telepon'     => $validated['no_telepon'],
            'foto'           => $fotoUrl,
            'status_aktif'   => $request->has('status_aktif') ? (bool)$request->status_aktif : true,
        ]);

        $anak = Anak::find($validated['anak_id']);
        return redirect()->back()->with('success', "Penjemput resmi {$validated['nama_penjemput']} berhasil didaftarkan untuk anak {$anak->nama_lengkap}!");
    }

    /**
     * Perbarui data penjemput resmi.
     */
    public function update(Request $request, $id)
    {
        $penjemput = PenjemputResmi::findOrFail($id);

        $validated = $request->validate([
            'nama_penjemput' => 'required|string|max:150',
            'hubungan'       => 'required|string|max:100',
            'no_telepon'     => 'required|string|max:20',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'status_aktif'   => 'required|boolean',
        ]);

        $updateData = [
            'nama_penjemput' => $validated['nama_penjemput'],
            'hubungan'       => $validated['hubungan'],
            'no_telepon'     => $validated['no_telepon'],
            'status_aktif'   => (bool)$validated['status_aktif'],
        ];

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = $file->hashName();
            $destinationPath = public_path('uploads/penjemput');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $updateData['foto'] = 'uploads/penjemput/' . $filename;
        }

        $penjemput->update($updateData);

        return redirect()->back()->with('success', "Data penjemput resmi {$penjemput->nama_penjemput} berhasil diperbarui!");
    }

    /**
     * Hapus data penjemput resmi.
     */
    public function destroy($id)
    {
        $penjemput = PenjemputResmi::findOrFail($id);
        $nama = $penjemput->nama_penjemput;
        $penjemput->delete();

        return redirect()->back()->with('success', "Penjemput resmi {$nama} berhasil dihapus.");
    }
}
