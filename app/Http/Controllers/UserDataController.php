<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DataPendaftar;
use Barryvdh\DomPDF\Facade\Pdf;

class UserDataController extends Controller
{
    /**
     * Tampilkan form data pendaftar
     */
    public function data()
    {
        $dataPendaftar = DataPendaftar::where('user_id', Auth::id())->first();
        return view('user.data', compact('dataPendaftar'));
    }

    /**
     * Simpan atau update data pendaftar
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|max:50',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'kk' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'akta' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'ijazah' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Ambil data lama atau buat baru
        $dataPendaftar = DataPendaftar::firstOrNew([
            'user_id' => Auth::id(),
        ]);

        // Simpan data teks
        $dataPendaftar->nama_lengkap = $request->nama_lengkap;
        $dataPendaftar->nik = $request->nik;
        $dataPendaftar->tempat_lahir = $request->tempat_lahir;
        $dataPendaftar->tanggal_lahir = $request->tanggal_lahir;
        $dataPendaftar->jenis_kelamin = $request->jenis_kelamin;
        $dataPendaftar->alamat = $request->alamat;
        $dataPendaftar->nama_ayah = $request->nama_ayah;
        $dataPendaftar->nama_ibu = $request->nama_ibu;

        // Simpan file jika ada upload baru
        foreach (['kk', 'akta', 'ijazah'] as $field) {
            if ($request->hasFile($field)) {
                $dataPendaftar->$field = $request->file($field)->store("dokumen/{$field}", 'public');
            }
        }

        $dataPendaftar->save();

        return redirect()->route('user.data')->with('success', 'Data pendaftar berhasil disimpan!');
    }

    /**
     * Tampilkan status pendaftaran
     */
    public function status()
    {
        $dataPendaftar = DataPendaftar::where('user_id', Auth::id())->first();
        return view('user.status', compact('dataPendaftar'));
    }

    /**
     * Tampilkan halaman bukti pendaftaran
     */
    // public function bukti()
    // {
    //     $dataPendaftar = DataPendaftar::where('user_id', Auth::id())->first();
    //     return view('user.bukti', compact('dataPendaftar'));
    // }
    public function bukti()
    {
        $dataPendaftar = DataPendaftar::where('user_id', Auth::id())->first();
        return view('user.bukti', compact('dataPendaftar'));
    }


    /**
     * Cetak bukti pendaftaran PDF
     */
  public function previewBukti()
    {
        $dataPendaftar = DataPendaftar::where('user_id', Auth::id())->first();

        if (!$dataPendaftar) {
            return redirect()->back()->with('error', 'Data pendaftar tidak ditemukan.');
        }

        return view('user.bukti', compact('dataPendaftar'));
    }

    public function cetakBukti()
    {
        // Pastikan user login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data pendaftar berdasarkan user yang login
        $dataPendaftar = DataPendaftar::where('user_id', Auth::id())->first();

        if (!$dataPendaftar) {
            return redirect()->route('user.bukti')->with('error', 'Data pendaftar tidak ditemukan.');
        }

        // Generate PDF dari blade
        $pdf = Pdf::loadView('user.bukti_pdf', compact('dataPendaftar'))
            ->setPaper('a4', 'portrait');

        // Pakai nama file aman (tanpa spasi & tanda kurung)
        $fileName = 'bukti-pendaftaran-' . $dataPendaftar->id . '.pdf';

        // Download PDF
        return $pdf->download($fileName);
    }
}
