<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategoris')->insert([
            [
                'nama_kategori' => 'Fiksi',
                'keterangan' => 'Buku cerita fiksi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Non-Fiksi',
                'keterangan' => 'Buku non-fiksi seperti biografi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Pendidikan',
                'keterangan' => 'Buku pelajaran dan edukasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}