<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'user_id',
        'nik',
        'nama',
        'jabatan',
        'divisi',
        'jenis_kelamin',
        'no_hp',
        'alamat',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function izinCuti()
    {
        return $this->hasMany(IzinCuti::class);
    }
}
