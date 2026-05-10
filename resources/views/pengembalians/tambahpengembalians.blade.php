@extends('layout.master')

@section('title', 'Tambah Pengembalian')
@section('header_title', 'Catat Pengembalian Manual')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('pengembalian.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <p class="text-slate-500">Mencatat riwayat buku yang sudah dikembalikan secara manual (arsip lampau).</p>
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
            <form action="{{ route('pengembalian.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="space-y-2">
                    <label for="siswa_id" class="block text-sm font-medium text-slate-700">Pilih Siswa</label>
                    <select name="siswa_id" id="siswa_id" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('siswa_id') border-rose-500 @enderror">
                        <option value="">-- Nama Siswa (NIS) --</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->nis }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="buku_id" class="block text-sm font-medium text-slate-700">Pilih Buku <span class="text-xs text-slate-400 font-normal ml-1">(Bisa pilih lebih dari satu)</span></label>
                    <select name="buku_id[]" id="buku_id" required multiple size="4"
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all custom-scroll @error('buku_id') border-rose-500 @enderror @error('buku_id.*') border-rose-500 @enderror">
                        @foreach($bukus as $buku)
                            <option value="{{ $buku->id }}" {{ in_array($buku->id, old('buku_id', [])) ? 'selected' : '' }} class="py-1">
                                {{ $buku->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Petugas Penerima</label>
                    <div class="flex items-center gap-2 w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-100 text-slate-700">
                        <i data-lucide="user-check" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                        <span class="font-medium">{{ auth()->user()->name }}</span>
                        <span class="text-xs text-slate-400 ml-1">(akun aktif)</span>
                    </div>
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-100 pt-6">
                    <div class="space-y-2">
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-slate-700">Tanggal Pinjam (Awal)</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_pinjam') border-rose-500 @enderror">
                    </div>

                    <div class="space-y-2">
                        <label for="tanggal_kembali" class="block text-sm font-medium text-slate-700">Batas Kembali (Deadline)</label>
                        <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_kembali') border-rose-500 @enderror">
                    </div>
                </div>

                <div class="space-y-2 border-t border-slate-100 pt-6">
                    <label for="tanggal_dikembalikan" class="block text-sm font-medium text-slate-700">Tanggal Aktual Dikembalikan</label>
                    <input type="date" name="tanggal_dikembalikan" id="tanggal_dikembalikan" value="{{ old('tanggal_dikembalikan', date('Y-m-d')) }}" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_dikembalikan') border-rose-500 @enderror">
                    <p class="text-xs text-slate-500 mt-1">Denda akan terhitung bila tgl aktual melewati batas deadline.</p>
                </div>

                <div class="space-y-2 hidden">
                    <input type="hidden" name="status" value="dikembalikan">
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white transition-all bg-emerald-600 rounded-xl hover:bg-emerald-700 focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-sm shadow-emerald-500/30">
                        Simpan Riwayat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
