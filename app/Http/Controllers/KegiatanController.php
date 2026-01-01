<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;




class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::where('user_id', Auth::id())->get();
        return view('kegiatan.index', compact('kegiatans'));
    }
    public function laporan(Request $request)
{
    $query = Kegiatan::where('user_id', Auth::id());

    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_selesai')) {
        $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
    }

    $kegiatans = $query->orderBy('tanggal', 'asc')->get();

    return view('kegiatan.laporan', compact('kegiatans'));
}


    public function create()
    {
        return view('kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Kegiatan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan');
    }

    public function edit(Kegiatan $kegiatan)
    {
        abort_if($kegiatan->user_id !== Auth::id(), 403);
        return view('kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        abort_if($kegiatan->user_id !== Auth::id(), 403);

        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $kegiatan->update([
            'judul' => $request->judul,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        abort_if($kegiatan->user_id !== Auth::id(), 403);

        $kegiatan->delete();

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus');
    }
    public function exportPdf(Request $request)
{
    $query = Kegiatan::where('user_id', Auth::id());

    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_selesai')) {
        $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
    }

    $kegiatans = $query->orderBy('tanggal', 'asc')->get();

    $pdf = Pdf::loadView('kegiatan.laporan-pdf', [
        'kegiatans' => $kegiatans,
        'user' => Auth::user(),
    ]);

    return $pdf->download('laporan-kegiatan.pdf');
}
public function statistik()
{
    // Ambil data jumlah kegiatan per bulan (SQLite)
    $data = DB::table('kegiatans')
        ->selectRaw("strftime('%m', tanggal) as bulan, COUNT(*) as total")
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

    // Konversi bulan ke nama bulan
    $bulan = $data->pluck('bulan')->map(function ($b) {
        return date('F', mktime(0, 0, 0, intval($b), 1));
    });

    $total = $data->pluck('total');

    return view('kegiatan.statistik', compact('bulan', 'total'));
}


}
