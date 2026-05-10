<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index() {
        $data = Kategori::all();
        return view('kategoris.index', compact('data'));
    }

    public function create() {
        return view('kategoris.tambahkategoris');
    }

    public function store(Request $request) {
        $request->validate([
            'nama_kategori' => 'required|string|max:150',
            'keterangan' => 'nullable|string',
        ]);

        Kategori::create($request->all());
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Kategori $kategori) {
        return view('kategoris.editkategoris', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori) {
        $request->validate([
            'nama_kategori' => 'required|string|max:150',
            'keterangan' => 'nullable|string',
        ]);

        $kategori->update($request->all());
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(Kategori $kategori) {
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
    }
}
