<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';

    protected $fillable = [
        'nama_kegiatan',
        'jenis',
        'lokasi',
        'tanggal',
        'kuota',
        'status',
        'id_admin'
    ];

    // Relasi: Kegiatan -> Admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    // Relasi: Kegiatan -> Pendaftaran
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'id_kegiatan');
    }

    // Hitung sisa kuota
    public function sisaKuota()
    {
        return $this->kuota - $this->pendaftaran()->count();
    }
}
