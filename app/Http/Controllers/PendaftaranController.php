<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function daftar($id_kegiatan)
    {
        $kegiatan = Kegiatan::findOrFail($id_kegiatan);

        if ($kegiatan->sisaKuota() <= 0) {
            return back()->with('error', 'Kuota kegiatan sudah penuh');
        }

        Pendaftaran::create([
            'nim' => session('user')->nim,
            'id_kegiatan' => $id_kegiatan,
            'tanggal_daftar' => now()
        ]);

        return back()->with('success', 'Berhasil mendaftar kegiatan');
    }
}