@extends('layout.master')

@section('title', 'Edit Pengembalian')
@section('header_title', 'Perbaiki Riwayat Pengembalian')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('pengembalian.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <p class="text-slate-500">Edit kesalahan data pada arsip yang sudah dikembalikan.</p>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 text-rose-800 text-sm border border-rose-100">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8">
            <form action="{{ route('pengembalian.update', $pengembalian->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Siswa --}}
                <div class="space-y-2">
                    <label for="siswa_id" class="block text-sm font-medium text-slate-700">Peminjam (Siswa)</label>
                    <select name="siswa_id" id="siswa_id" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('siswa_id') border-rose-500 @enderror">
                        <option value="">-- Nama Siswa (NIS) --</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id', $pengembalian->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->nis }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Buku — read-only, tampilkan buku yang sudah terpilih --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Buku Dikembalikan</label>
                    <div class="w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-100 min-h-[48px]">
                        @if($selectedBukus->isNotEmpty())
                            <div class="flex flex-wrap gap-2">
                                @foreach($selectedBukus as $sb)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-lg">
                                        <i data-lucide="book-open" class="w-3 h-3"></i>
                                        {{ $sb->judul }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-slate-400 italic">Tidak ada data buku.</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-400">Koleksi buku tidak dapat diubah di sini. Hapus dan buat entri baru jika diperlukan.</p>
                </div>

                {{-- Petugas --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Petugas Penerima</label>
                    <div class="flex items-center gap-2 w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-100 text-slate-700">
                        <i data-lucide="user-check" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                        <span class="font-medium">{{ $pengembalian->user?->name ?? auth()->user()->name }}</span>
                        <span class="text-xs text-slate-400 ml-1">(petugas input)</span>
                    </div>
                    <input type="hidden" name="user_id" value="{{ $pengembalian->user_id ?? auth()->id() }}">
                </div>

                {{-- Tanggal Pinjam & Batas Kembali --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-100 pt-6">
                    <div class="space-y-2">
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-slate-700">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', $pengembalian->tanggal_pinjam) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_pinjam') border-rose-500 @enderror">
                    </div>

                    <div class="space-y-2">
                        <label for="tanggal_kembali" class="block text-sm font-medium text-slate-700">Batas Kembali</label>
                        <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', $pengembalian->tanggal_kembali) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_kembali') border-rose-500 @enderror">
                    </div>
                </div>

                {{-- Tanggal Dikembalikan & Denda --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-100 pt-6">
                    <div class="space-y-2">
                        <label for="tanggal_dikembalikan" class="block text-sm font-medium text-slate-700">Penyerahan (Real)</label>
                        <input type="date" name="tanggal_dikembalikan" id="tanggal_dikembalikan" value="{{ old('tanggal_dikembalikan', $pengembalian->tanggal_dikembalikan) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_dikembalikan') border-rose-500 @enderror">
                    </div>

                    <div class="space-y-2">
                        <label for="denda" class="block text-sm font-medium text-slate-700">Koreksi Denda (Rp)</label>
                        <input type="number" name="denda" id="denda" value="{{ old('denda', $pengembalian->denda) }}" min="0" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('denda') border-rose-500 @enderror">
                    </div>
                </div>

                {{-- Status Denda --}}
                <div class="space-y-2 border-t border-slate-100 pt-6">
                    <label for="status_denda" class="block text-sm font-medium text-slate-700">Status Pembayaran Denda</label>
                    <select name="status_denda" id="status_denda" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('status_denda') border-rose-500 @enderror">
                        <option value="belum_dibayar" {{ old('status_denda', $pengembalian->status_denda) == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                        <option value="sudah_dibayar" {{ old('status_denda', $pengembalian->status_denda) == 'sudah_dibayar' ? 'selected' : '' }}>Lunas / Sudah Dibayar</option>
                    </select>
                    <p class="text-xs text-slate-400">Jika diubah ke "Lunas", nominal denda akan direset ke Rp 0 secara otomatis.</p>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white transition-all bg-emerald-600 rounded-xl hover:bg-emerald-700 focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-sm shadow-emerald-500/30">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
