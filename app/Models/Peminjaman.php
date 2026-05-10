<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';
    protected $fillable = ['siswa_id', 'buku_ids', 'user_id', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'tanggal_dikembalikan', 'denda', 'denda_dibayar', 'status_denda', 'tanggal_denda_terakhir'];

    protected $casts = [
        'buku_ids' => 'array',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Method pembantu untuk mengambil koleksi semua Buku berdasarkan array buku_ids
    public function bukus()
    {
        if (empty($this->buku_ids)) return collect([]);
        return Buku::whereIn('id', $this->buku_ids)->get();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
