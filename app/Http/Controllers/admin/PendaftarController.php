<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PendaftarExport;
use App\Models\DataPendaftar;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PendaftarController extends Controller
{
    public function index()
    {
        $pendaftar = DataPendaftar::latest()->get();
        return view('admin.pendaftar.index', compact('pendaftar'));
    }

    public function verifikasi()
    {
        $pendaftar = DataPendaftar::where('status', 'Pending')->get();
        return view('admin.pendaftar.verifikasi', compact('pendaftar'));
    }

    public function arsip(Request $request)
    {
        $query = $request->input('search');

        $pendaftar = DataPendaftar::query()
            ->whereIn('status', ['Terverifikasi', 'Ditolak'])
            ->when($query, function ($q) use ($query) {
                $q->where('nama_lengkap', 'like', "%{$query}%")
                    ->orWhere('nik', 'like', "%{$query}%");
            })
            ->orderBy('nama_lengkap', 'asc')
            ->paginate(10);

        return view('admin.pendaftar.arsip', compact('pendaftar', 'query'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pendaftar = DataPendaftar::findOrFail($id);
        $pendaftar->status = $request->status;
        $pendaftar->save();

        return back()->with('success', 'Status pendaftar berhasil diperbarui.');
    }
    public function show($id)
    {
        // Ambil data pendaftar berdasarkan ID
        $pendaftar = DataPendaftar::findOrFail($id);

        // Kirim data ke view
        return view('admin.pendaftar.show', compact('pendaftar'));
    }
    public function export()
    {
        $fileName = 'data_pendaftar_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new PendaftarExport, $fileName);
    }
    public function exportPdf()
{
    $pendaftar = DataPendaftar::orderBy('nama_lengkap')->get();

    // Generate tanggal
    $tanggal = now()->translatedFormat('d F Y');

    $pdf = Pdf::loadView('admin.pendaftar.export_pdf', compact('pendaftar', 'tanggal'))
              ->setPaper('A4', 'landscape');

    return $pdf->download('Backup_Data_Pendaftar_'.$tanggal.'.pdf');
}
}
