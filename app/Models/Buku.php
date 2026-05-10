<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';
    protected $fillable = ['id_buku', 'judul', 'penulis', 'tahun_terbit', 'kategori_id', 'rak', 'stok'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
