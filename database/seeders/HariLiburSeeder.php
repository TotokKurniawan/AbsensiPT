<?php

namespace Database\Seeders;

use App\Models\HariLibur;
use Illuminate\Database\Seeder;

class HariLiburSeeder extends Seeder
{
    public function run(): void
    {
        HariLibur::create([
            'tanggal' => '2026-01-01',
            'keterangan' => 'Tahun Baru'
        ]);

        HariLibur::create([
            'tanggal' => '2026-05-01',
            'keterangan' => 'Hari Buruh'
        ]);
    }
}
