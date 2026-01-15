<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Laporan;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan', [
            'laporan' => Laporan::with('kegiatan')->get()
        ]);
    }

    public function generate($id_kegiatan)
    {
        $kegiatan = Kegiatan::findOrFail($id_kegiatan);

        Laporan::create([
            'id_kegiatan' => $id_kegiatan,
            'total_peserta' => $kegiatan->pendaftaran()->count(),
            'tanggal_laporan' => now(),
            'keterangan' => 'Laporan otomatis kegiatan'
        ]);

        return back()->with('success', 'Laporan berhasil dibuat');
    }
}
