<?php

namespace Database\Seeders;

use App\Models\JenisPelanggaran;
use Illuminate\Database\Seeder;

class JenisPelanggaranSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Terlambat masuk sekolah', 'poin' => 5],
            ['nama' => 'Tidak memakai seragam lengkap', 'poin' => 10],
            ['nama' => 'Tidak mengerjakan tugas', 'poin' => 10],
            ['nama' => 'Membolos', 'poin' => 25],
            ['nama' => 'Merokok di lingkungan sekolah', 'poin' => 50],
            ['nama' => 'Berkelahi', 'poin' => 75],
        ];

        foreach ($data as $item) {
            JenisPelanggaran::create($item);
        }
    }
}