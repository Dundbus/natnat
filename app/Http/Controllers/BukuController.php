<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Buku;
use App\Models\Kategori;

class BukuController extends Controller
{
    public function index() {
        $data = Buku::with('kategori')->get();
        return view('bukus.index', compact('data'));
    }

    public function create() {
        $kategoris = Kategori::all();
        
        $lastBuku = Buku::whereNotNull('id_buku')->orderBy('id_buku', 'desc')->first();
        $nextId = 'BUK-0001';
        if ($lastBuku && preg_match('/^BUK-(\d+)$/', $lastBuku->id_buku, $matches)) {
            $nextId = 'BUK-' . str_pad((int)$matches[1] + 1, 4, '0', STR_PAD_LEFT);
        }

        return view('bukus.tambahbukus', compact('kategoris', 'nextId'));
    }

    public function store(Request $request) {
        // Jika id_buku kosong dari request (karena mungkin disabled), kita generate ulang di backend
        if (!$request->filled('id_buku')) {
            $lastBuku = Buku::whereNotNull('id_buku')->orderBy('id_buku', 'desc')->first();
            $nextId = 'BUK-0001';
            if ($lastBuku && preg_match('/^BUK-(\d+)$/', $lastBuku->id_buku, $matches)) {
                $nextId = 'BUK-' . str_pad((int)$matches[1] + 1, 4, '0', STR_PAD_LEFT);
            }
            $request->merge(['id_buku' => $nextId]);
        }

        $request->validate([
            'id_buku' => 'nullable|string|max:100|unique:bukus,id_buku',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric|digits:4',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'rak' => 'nullable|string|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        Buku::create($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Buku $buku) {
        $kategoris = Kategori::all();
        return view('bukus.editbukus', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Buku $buku) {
        $request->validate([
            'id_buku' => 'nullable|string|max:100|unique:bukus,id_buku,' . $buku->id,
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric|digits:4',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'rak' => 'nullable|string|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        $buku->update($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy(Buku $buku) {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}
