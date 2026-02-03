<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@primabintang.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif'
        ]);


        User::create([
            'name' => 'Budi Santoso',
            'email' => 'karyawan@primabintang.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'status' => 'aktif'
        ]);
    }
}
