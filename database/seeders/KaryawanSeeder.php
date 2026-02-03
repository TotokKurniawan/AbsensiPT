<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'karyawan@primabintang.com')->first();

        Karyawan::create([
            'user_id' => $user->id,
            'nik' => 'EMP001',
            'nama' => 'Budi Santoso',
            'jabatan' => 'Staff IT',
            'divisi' => 'IT',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
            'alamat' => 'Semarang',
            'status' => 'aktif'
        ]);
    }
}
