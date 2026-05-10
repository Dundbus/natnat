@extends('layout.master')

@section('title', 'Tambah Peminjaman')
@section('header_title', 'Catat Peminjaman')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('peminjaman.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <p class="text-slate-500">Mencatat transaksi peminjaman buku perpustakaan.</p>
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
            <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-6">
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
                    <label for="buku_id" class="block text-sm font-medium text-slate-700">Pilih Buku <span class="text-xs text-slate-400 font-normal ml-1">(Gunakan CTRL/SHIFT untuk memilih lebih dari satu)</span></label>
                    <select name="buku_id[]" id="buku_id" required multiple size="5"
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all custom-scroll @error('buku_id') border-rose-500 @enderror @error('buku_id.*') border-rose-500 @enderror">
                        @foreach($bukus as $buku)
                            @if($buku->stok > 0)
                                <option value="{{ $buku->id }}"
                                    {{ in_array($buku->id, old('buku_id', [])) ? 'selected' : '' }}
                                    class="py-1">
                                    {{ $buku->judul }} — Stok: {{ $buku->stok }}
                                </option>
                            @else
                                <option value="{{ $buku->id }}" disabled
                                    class="py-1 text-slate-400 bg-slate-100">
                                    {{ $buku->judul }} — ⚠ STOK HABIS
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <p class="text-xs text-slate-400 mt-1">Buku yang <span class="text-rose-500 font-medium">berwarna abu-abu</span> tidak dapat dipilih karena stok habis.</p>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Petugas / PIC</label>
                    <div class="flex items-center gap-2 w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-100 text-slate-700">
                        <i data-lucide="user-check" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                        <span class="font-medium">{{ auth()->user()->name }}</span>
                        <span class="text-xs text-slate-400 ml-1">(akun aktif)</span>
                    </div>
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-100 pt-6">
                    <div class="space-y-2">
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-slate-700">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_pinjam') border-rose-500 @enderror">
                    </div>

                    <div class="space-y-2">
                        <label for="jangka_waktu" class="block text-sm font-medium text-slate-700">Jangka Waktu Peminjaman (Hari)</label>
                        <input type="number" name="jangka_waktu" id="jangka_waktu" value="{{ old('jangka_waktu', 7) }}" min="1" max="30" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('jangka_waktu') border-rose-500 @enderror">
                        <p class="text-xs text-slate-500 mt-1">Maksimal peminjaman <span class="text-amber-600 font-medium">30 hari (1 bulan)</span>.</p>
                    </div>
                </div>

                {{-- Preview otomatis batas kembali --}}
                <div id="preview-batas-kembali" class="flex items-center gap-3 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl text-sm">
                    <i data-lucide="calendar-check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span class="text-slate-600">Batas pengembalian: </span>
                    <span id="preview-tanggal" class="font-semibold text-emerald-700">—</span>
                    <span id="preview-max-warning" class="ml-auto text-xs text-amber-600 font-medium hidden">⚠ Batas maks. 30 hari</span>
                </div>

                <div class="space-y-2 hidden">
                    <input type="hidden" name="status" value="dipinjam">
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white transition-all bg-emerald-600 rounded-xl hover:bg-emerald-700 focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-sm shadow-emerald-500/30">
                        Proses Pinjam
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const MAX_HARI = 30;

    function hitungBatasKembali() {
        const tanggalPinjamInput = document.getElementById('tanggal_pinjam');
        const jangkaWaktuInput   = document.getElementById('jangka_waktu');
        const previewTanggal     = document.getElementById('preview-tanggal');
        const previewWarning     = document.getElementById('preview-max-warning');
        const previewBox         = document.getElementById('preview-batas-kembali');

        const tanggal = tanggalPinjamInput.value;
        let hari      = parseInt(jangkaWaktuInput.value) || 0;

        // Clamp ke maksimal
        const melebihi = hari > MAX_HARI;
        if (melebihi) {
            hari = MAX_HARI;
            jangkaWaktuInput.value = MAX_HARI;
        }

        previewWarning.classList.toggle('hidden', !melebihi);

        if (!tanggal || hari < 1) {
            previewTanggal.textContent = '—';
            return;
        }

        const tglPinjam = new Date(tanggal);
        tglPinjam.setDate(tglPinjam.getDate() + hari);

        const formatTanggal = tglPinjam.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        previewTanggal.textContent = formatTanggal;

        // Ubah warna box jika mendekati/melebihi batas
        previewBox.classList.toggle('bg-amber-50',  hari >= 25);
        previewBox.classList.toggle('border-amber-200', hari >= 25);
        previewBox.classList.toggle('bg-emerald-50', hari < 25);
        previewBox.classList.toggle('border-emerald-200', hari < 25);
    }

    document.getElementById('tanggal_pinjam').addEventListener('change', hitungBatasKembali);
    document.getElementById('jangka_waktu').addEventListener('input', hitungBatasKembali);

    // Jalankan saat pertama kali load
    document.addEventListener('DOMContentLoaded', hitungBatasKembali);
</script>
@endpush
