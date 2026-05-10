<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Siswa;

class SiswaController extends Controller
{
    public function index() {
        $data = Siswa::all();
        return view('siswas.index', compact('data'));
    }

    public function create() {
        return view('siswas.tambahsiswas');
    }

    public function store(Request $request) {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'nis'   => 'required|string|unique:siswas,nis|max:50',
            'kelas' => 'required|string|max:100',
        ]);

        Siswa::create($request->only(['nama', 'nis', 'kelas']));
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function edit(Siswa $siswa) {
        return view('siswas.editsiswas', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa) {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'nis'   => 'required|string|max:50|unique:siswas,nis,' . $siswa->id,
            'kelas' => 'required|string|max:100',
        ]);

        $siswa->update($request->only(['nama', 'nis', 'kelas']));
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diupdate');
    }

    public function destroy(Siswa $siswa) {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus');
    }
}
