<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKegiatan = Kegiatan::where('user_id', Auth::id())->count();
        $kegiatanBulanIni = Kegiatan::where('user_id', Auth::id())
            ->whereMonth('tanggal', now()->month)
            ->count();
        $kegiatanTerakhir = Kegiatan::where('user_id', Auth::id())
            ->latest('tanggal')
            ->first()?->judul;

        return view('dashboard', compact('totalKegiatan', 'kegiatanBulanIni', 'kegiatanTerakhir'));
    }
}
