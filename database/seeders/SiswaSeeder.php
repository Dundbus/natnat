<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'nama' => 'Ahmad Fauzi',
                'nis' => '12345',
                'kelas' => '10A',
                'jurusan' => 'IPA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso',
                'nis' => '12346',
                'kelas' => '10B',
                'jurusan' => 'IPS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Citra Dewi',
                'nis' => '12347',
                'kelas' => '11A',
                'jurusan' => 'IPA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dedi Rahman',
                'nis' => '12348',
                'kelas' => '11B',
                'jurusan' => 'IPS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Eka Sari',
                'nis' => '12349',
                'kelas' => '12A',
                'jurusan' => 'IPA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}