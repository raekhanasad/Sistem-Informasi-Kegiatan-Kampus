<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'nama_admin',
        'username',
        'password'
    ];

    protected $hidden = ['password'];

    // Relasi: Admin -> Kegiatan
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'id_admin');
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
}
