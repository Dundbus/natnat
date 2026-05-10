@extends('layout.master')

@section('title', 'Proses Peminjaman')
@section('header_title', 'Proses & Edit Peminjaman')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('peminjaman.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <p class="text-slate-500">Edit data sirkulasi atau proses pengembalian buku.</p>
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
            <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label for="siswa_id" class="block text-sm font-medium text-slate-700">Peminjam (Siswa)</label>
                    <select name="siswa_id" id="siswa_id" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('siswa_id') border-rose-500 @enderror">
                        <option value="">-- Nama Siswa (NIS) --</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id', $peminjaman->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->nis }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="buku_id" class="block text-sm font-medium text-slate-700">Buku Dipinjam</label>
                    {{-- Tampilkan buku yang sudah terpilih sebagai tag --}}
                    <div class="mb-2 flex flex-wrap gap-2">
                        @foreach($bukus as $buku)
                            @if(in_array($buku->id, $peminjaman->buku_ids ?? []))
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-800 border border-blue-200 rounded-lg">
                                    <i data-lucide="book-open" class="w-3 h-3"></i>{{ $buku->judul }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                    <select name="buku_id[]" id="buku_id" multiple required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('buku_id') border-rose-500 @enderror"
                        size="5">
                        @foreach($bukus as $buku)
                            <option value="{{ $buku->id }}"
                                {{ in_array($buku->id, old('buku_id', $peminjaman->buku_ids ?? [])) ? 'selected' : '' }}>
                                {{ $buku->judul }} - Stok: {{ $buku->stok }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-slate-400 mt-1">Tahan <kbd class="px-1.5 py-0.5 text-[10px] border border-slate-200 rounded bg-slate-100">Ctrl</kbd> untuk memilih beberapa buku.</p>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Petugas / PIC</label>
                    <div class="flex items-center gap-2 w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-100 text-slate-700">
                        <i data-lucide="user-check" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                        <span class="font-medium">{{ $peminjaman->user?->name ?? auth()->user()->name }}</span>
                        <span class="text-xs text-slate-400 ml-1">(petugas input)</span>
                    </div>
                    <input type="hidden" name="user_id" value="{{ $peminjaman->user_id ?? auth()->id() }}">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-100 pt-6">
                    <div class="space-y-2">
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-slate-700">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" required
                            class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_pinjam') border-rose-500 @enderror">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-slate-700">Batas Kembali</label>
                        {{-- Hidden input agar nilai tetap dikirim ke server --}}
                        <input type="hidden" name="tanggal_kembali" id="tanggal_kembali_hidden" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}">
                        {{-- Tampilan read-only --}}
                        <div class="flex items-center gap-2 w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-100 text-slate-500 cursor-not-allowed">
                            <i data-lucide="calendar-clock" class="w-4 h-4 text-slate-400 shrink-0"></i>
                            <span id="display-tanggal-kembali">
                                @if($peminjaman->tanggal_kembali)
                                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->locale('id')->translatedFormat('l, d F Y') }}
                                @else
                                    —
                                @endif
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Diatur otomatis saat peminjaman dibuat.</p>
                    </div>
                </div>


                <div class="space-y-2 border-t border-slate-100 pt-6">
                    <label for="status" class="block text-sm font-medium text-slate-700">Status Sirkulasi</label>
                    <select name="status" id="status" required
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('status') border-rose-500 @enderror">
                        <option value="dipinjam" {{ old('status', $peminjaman->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ old('status', $peminjaman->status) == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                    <p class="text-xs text-slate-500 mt-2">Denda keterlambatan (Rp1.000/hari) akan otomatis dihitung saat diubah ke 'Dikembalikan'.</p>
                </div>

                {{-- Field tanggal dikembalikan: muncul saat status = dikembalikan --}}
                <div id="section-tanggal-dikembalikan" class="space-y-2 border-t border-slate-100 pt-6"
                    style="{{ old('status', $peminjaman->status) == 'dikembalikan' ? '' : 'display:none;' }}">
                    <label for="tanggal_dikembalikan" class="block text-sm font-medium text-slate-700">
                        Tanggal Dikembalikan
                        <span class="text-rose-500 ml-0.5">*</span>
                    </label>
                    <input type="date" name="tanggal_dikembalikan" id="tanggal_dikembalikan"
                        value="{{ old('tanggal_dikembalikan', $peminjaman->tanggal_dikembalikan ?? date('Y-m-d')) }}"
                        class="w-full px-4 py-3 text-sm border outline-none border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all @error('tanggal_dikembalikan') border-rose-500 @enderror">
                    <p class="text-xs text-slate-500 mt-1">Denda dihitung otomatis berdasarkan selisih antara batas kembali dan tanggal dikembalikan.</p>
                    @error('tanggal_dikembalikan')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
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

@push('scripts')
<script>
    const statusSelect = document.getElementById('status');
    const sectionTanggal = document.getElementById('section-tanggal-dikembalikan');
    const inputTanggalDikembalikan = document.getElementById('tanggal_dikembalikan');

    function toggleTanggalDikembalikan() {
        const isDikembalikan = statusSelect.value === 'dikembalikan';
        sectionTanggal.style.display = isDikembalikan ? '' : 'none';
        inputTanggalDikembalikan.required = isDikembalikan;

        // Set default hari ini jika belum ada nilai
        if (isDikembalikan && !inputTanggalDikembalikan.value) {
            const today = new Date().toISOString().split('T')[0];
            inputTanggalDikembalikan.value = today;
        }
    }

    statusSelect.addEventListener('change', toggleTanggalDikembalikan);
    document.addEventListener('DOMContentLoaded', toggleTanggalDikembalikan);
</script>
@endpush
