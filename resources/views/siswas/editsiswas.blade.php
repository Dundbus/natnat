@extends('layout.master')

@section('title', 'Edit Data Siswa')
@section('header_title', 'Edit Data Siswa')

@php
    // Parse kolom kelas yang tersimpan (mis. "X RPL 1") ke 3 bagian
    $kelasParts   = explode(' ', old('kelas', $siswa->kelas), 3);
    $savedTingkat = $kelasParts[0] ?? '';
    $savedJurusan = $kelasParts[1] ?? '';
    $savedNomor   = $kelasParts[2] ?? '';
@endphp

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('siswa.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <p class="text-slate-500">Silakan perbarui formulir di bawah ini untuk mengubah data siswa.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8">
            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="space-y-2">
                    <label for="nama" class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $siswa->nama) }}" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('nama') border-rose-500 focus:ring-rose-500/20 focus:border-rose-500 @enderror"
                        placeholder="John Doe">
                    @error('nama')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NIS -->
                <div class="space-y-2">
                    <label for="nis" class="block text-sm font-medium text-slate-700">NIS (Nomor Induk Siswa)</label>
                    <input type="text" name="nis" id="nis" value="{{ old('nis', $siswa->nis) }}" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('nis') border-rose-500 focus:ring-rose-500/20 focus:border-rose-500 @enderror"
                        placeholder="123456789">
                    @error('nis')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kelas: Tingkat + Jurusan + Nomor -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Kelas</label>
                    <div class="grid grid-cols-3 gap-3">
                        <!-- Tingkat -->
                        <select id="tingkat" required
                            class="px-3 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="" disabled {{ !$savedTingkat ? 'selected' : '' }}>Tingkat</option>
                            <option value="X"   {{ $savedTingkat == 'X'   ? 'selected' : '' }}>X</option>
                            <option value="XI"  {{ $savedTingkat == 'XI'  ? 'selected' : '' }}>XI</option>
                            <option value="XII" {{ $savedTingkat == 'XII' ? 'selected' : '' }}>XII</option>
                        </select>

                        <!-- Jurusan -->
                        <select id="jurusan_input" required
                            class="px-3 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="" disabled {{ !$savedJurusan ? 'selected' : '' }}>Jurusan</option>
                            <option value="PPLG"  {{ $savedJurusan == 'PPLG'  ? 'selected' : '' }}>PPLG</option>
                            <option value="DKV"  {{ $savedJurusan == 'DKV'  ? 'selected' : '' }}>DKV</option>
                            <option value="TJKT" {{ $savedJurusan == 'TJKT' ? 'selected' : '' }}>TJKT</option>
                            <option value="BD" {{ $savedJurusan == 'BD' ? 'selected' : '' }}>BD</option>
                        </select>

                        <!-- Nomor kelas -->
                        <select id="nomor_kelas" required
                            class="px-3 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="" disabled {{ !$savedNomor ? 'selected' : '' }}>No.</option>
                            @for ($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}" {{ $savedNomor == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Pratinjau & hidden input kelas gabungan --}}
                    <div id="preview-kelas" class="flex items-center gap-2 px-4 py-2.5 bg-indigo-50 border border-indigo-200 rounded-xl text-sm text-indigo-700 font-medium {{ $savedTingkat && $savedJurusan && $savedNomor ? '' : 'hidden' }}">
                        <i data-lucide="layers" class="w-4 h-4 shrink-0"></i>
                        <span id="preview-kelas-text">{{ $siswa->kelas }}</span>
                    </div>
                    <input type="hidden" name="kelas" id="kelas" value="{{ old('kelas', $siswa->kelas) }}">
                    @error('kelas')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit"
                        class="px-6 py-2.5 text-sm font-medium text-white transition-all bg-amber-600 rounded-xl hover:bg-amber-700 focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 shadow-sm shadow-amber-500/30">
                        Perbarui Data Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const tingkatEl   = document.getElementById('tingkat');
    const jurusanEl   = document.getElementById('jurusan_input');
    const nomorEl     = document.getElementById('nomor_kelas');
    const kelasHidden = document.getElementById('kelas');
    const previewBox  = document.getElementById('preview-kelas');
    const previewText = document.getElementById('preview-kelas-text');

    function updateKelas() {
        const t = tingkatEl.value;
        const j = jurusanEl.value;
        const n = nomorEl.value;

        if (t && j && n) {
            const gabungan = `${t} ${j} ${n}`;
            kelasHidden.value = gabungan;
            previewText.textContent = gabungan;
            previewBox.classList.remove('hidden');
        } else {
            kelasHidden.value = '';
            previewBox.classList.add('hidden');
        }
    }

    tingkatEl.addEventListener('change', updateKelas);
    jurusanEl.addEventListener('change', updateKelas);
    nomorEl.addEventListener('change', updateKelas);

    document.addEventListener('DOMContentLoaded', updateKelas);
</script>
@endpush
