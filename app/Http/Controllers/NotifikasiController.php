<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->get('filter', 'semua');

        $query = Notifikasi::where('user_id', $user->id)->latest('id');
        if ($filter === 'belum_dibaca') {
            $query->whereNull('dibaca_pada');
        }

        $notifikasis = $query->paginate(15)->withQueryString();
        $totalBelumDibaca = Notifikasi::where('user_id', $user->id)->belumDibaca()->count();

        $layout = match ($user->role) {
            'admin'    => 'layouts.app',
            'pengasuh' => 'layouts.pengasuh',
            default    => 'layouts.orangtua',
        };

        $routePrefix = match ($user->role) {
            'admin'    => 'admin.notifikasi',
            'pengasuh' => 'pengasuh.notifikasi',
            default    => 'orangtua.notifikasi',
        };

        return view('notifikasi.index', compact(
            'notifikasis',
            'totalBelumDibaca',
            'filter',
            'layout',
            'routePrefix'
        ));
    }

    public function baca(Notifikasi $notifikasi)
    {
        if ($notifikasi->user_id !== Auth::id()) {
            abort(403);
        }

        if (is_null($notifikasi->dibaca_pada)) {
            $notifikasi->update(['dibaca_pada' => now()]);
        }

        if (!empty($notifikasi->tautan)) {
            return redirect($notifikasi->tautan);
        }

        return redirect()->back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function bacaSemua()
    {
        Notifikasi::where('user_id', Auth::id())
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Notifikasi $notifikasi)
    {
        if ($notifikasi->user_id !== Auth::id()) {
            abort(403);
        }

        $notifikasi->delete();

        return redirect()->back()->with('success', 'Notifikasi dihapus.');
    }
}
