<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    // Dashboard admin
    public function index()
    {
        return view('admin.kegiatan', [
            'kegiatan' => Kegiatan::all()
        ]);
    }

    // Simpan kegiatan
    public function store(Request $request)
    {
        Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'jenis' => $request->jenis,
            'lokasi' => $request->lokasi,
            'tanggal' => $request->tanggal,
            'kuota' => $request->kuota,
            'status' => 'aktif',
            'id_admin' => session('user')->id_admin
        ]);

        return back()->with('success', 'Kegiatan berhasil ditambahkan');
    }

    // Hapus kegiatan
    public function destroy($id)
    {
        Kegiatan::findOrFail($id)->delete();
        return back()->with('success', 'Kegiatan dihapus');
    }
}
