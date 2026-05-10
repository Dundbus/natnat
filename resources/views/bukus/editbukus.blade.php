@extends('layout.master')

@section('title', 'Edit Buku')
@section('header_title', 'Edit Data Buku')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('buku.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <p class="text-slate-500">Ubah rincian informasi buku perpustakaan.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8">
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="id_buku" class="block text-sm font-medium text-slate-700">ID Buku</label>
                        <input type="text" name="id_buku" id="id_buku" value="{{ old('id_buku', $buku->id_buku) }}"
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('id_buku') border-rose-500 @enderror"
                            placeholder="Contoh: BUK-001">
                        @error('id_buku') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="rak" class="block text-sm font-medium text-slate-700">Letak Rak</label>
                        <input type="text" name="rak" id="rak" value="{{ old('rak', $buku->rak) }}"
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('rak') border-rose-500 @enderror"
                            placeholder="Contoh: Rak A1">
                        @error('rak') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="judul" class="block text-sm font-medium text-slate-700">Judul Buku</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul', $buku->judul) }}" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('judul') border-rose-500 @enderror"
                        placeholder="Masukkan judul buku">
                    @error('judul') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="penulis" class="block text-sm font-medium text-slate-700">Penulis</label>
                        <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $buku->penulis) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('penulis') border-rose-500 @enderror"
                            placeholder="Nama penulis">
                        @error('penulis') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="tahun_terbit" class="block text-sm font-medium text-slate-700">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" id="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('tahun_terbit') border-rose-500 @enderror"
                            placeholder="YYYY">
                        @error('tahun_terbit') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="kategori_id" class="block text-sm font-medium text-slate-700">Kategori</label>
                        <select name="kategori_id" id="kategori_id"
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('kategori_id') border-rose-500 @enderror">
                            <option value="">-- Tanpa Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="stok" class="block text-sm font-medium text-slate-700">Stok</label>
                        <input type="number" name="stok" id="stok" value="{{ old('stok', $buku->stok) }}" required min="0"
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('stok') border-rose-500 @enderror">
                        @error('stok') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white transition-all bg-amber-600 rounded-xl hover:bg-amber-700 focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 shadow-sm shadow-amber-500/30">
                        Perbarui Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
