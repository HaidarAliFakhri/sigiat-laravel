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
    // Ambil data per bulan untuk user yang sedang login
    $data = DB::table('kegiatans')
        ->selectRaw('strftime("%m", tanggal) as bulan, COUNT(*) as total')
        ->where('user_id', Auth::id())
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

    // Pastikan semua bulan tetap muncul meskipun kosong
    $allMonths = range(1, 12);
    $bulan = collect($allMonths)->map(function ($m) use ($data) {
        $item = $data->firstWhere('bulan', str_pad($m, 2, '0', STR_PAD_LEFT));
        return date('F', mktime(0, 0, 0, $m, 1));
    });

    $total = collect($allMonths)->map(function ($m) use ($data) {
        $item = $data->firstWhere('bulan', str_pad($m, 2, '0', STR_PAD_LEFT));
        return $item ? $item->total : 0;
    });

    return view('kegiatan.statistik', compact('bulan', 'total'));
}


}
