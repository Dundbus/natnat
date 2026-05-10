<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bukus')->insert([
            [
                'judul' => 'Harry Potter',
                'penulis' => 'J.K. Rowling',
                'tahun_terbit' => 1997,
                'kategori_id' => 1, 
                'stok' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Biografi Einstein',
                'penulis' => 'Walter Isaacson',
                'tahun_terbit' => 2007,
                'kategori_id' => 2,
                'stok' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Matematika Dasar',
                'penulis' => 'Tim Penulis',
                'tahun_terbit' => 2020,
                'kategori_id' => 3,
                'stok' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'The Lord of the Rings',
                'penulis' => 'J.R.R. Tolkien',
                'tahun_terbit' => 1954,
                'kategori_id' => 1,
                'stok' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Sejarah Dunia',
                'penulis' => 'Will Durant',
                'tahun_terbit' => 1935,
                'kategori_id' => 2,
                'stok' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}