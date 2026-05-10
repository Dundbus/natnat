@extends('layout.master')

@section('title', 'Sirkulasi Pengembalian')
@section('header_title', 'Data Pengembalian')

@section('content')
    <div class="space-y-6">
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 relative" role="alert">
                <span class="font-medium">Berhasil!</span> {{ session('success') }}
            </div>
        @endif
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <p class="text-slate-500">Kelola riwayat buku perpustakaan yang telah dikembalikan.</p>
            <a href="{{ route('pengembalian.create') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition-colors rounded-xl bg-emerald-600 hover:bg-emerald-700 shadow-sm shadow-emerald-600/20">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Manual
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs font-medium text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-6 py-4">No</th>
                            <th scope="col" class="px-6 py-4">Siswa</th>
                            <th scope="col" class="px-6 py-4">Buku</th>
                            <th scope="col" class="px-6 py-4 text-center">Batas Kembali</th>
                            <th scope="col" class="px-6 py-4 text-center">Dikembalikan</th>
                            <th scope="col" class="px-6 py-4 text-center">Denda</th>
                            <th scope="col" class="px-6 py-4 text-center">Petugas Penerima</th>
                            <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($data as $index => $pengembalian)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900 border-l-[3px] border-transparent">
                                    {{ $pengembalian->siswa?->nama ?? $pengembalian->siswa_id }}</td>
                                <td class="px-6 py-4 text-slate-900">
                                    <ul class="list-disc list-inside text-sm">
                                        @foreach($pengembalian->bukus() as $buku)
                                            <li>{{ $buku->judul }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-6 py-4 text-center text-slate-500">{{ $pengembalian->tanggal_kembali ?? '-' }}</td>
                                <td class="px-6 py-4 text-center text-emerald-600 font-medium">{{ $pengembalian->tanggal_dikembalikan ?? '-' }}</td>
                                <td class="px-6 py-4 text-center font-medium">
                                    @if($pengembalian->denda > 0)
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="px-2.5 py-1 text-xs font-medium inline-flex rounded-md bg-rose-100 text-rose-700 border border-rose-200">Rp. {{ number_format(abs($pengembalian->denda), 0, ',', '.') }}</span>
                                            @if($pengembalian->status_denda === 'sudah_dibayar')
                                                <span class="px-2.5 py-0.5 text-[10px] font-medium inline-flex rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200">Lunas</span>
                                            @else
                                                <span class="px-2.5 py-0.5 text-[10px] font-medium inline-flex rounded-md bg-amber-100 text-amber-700 border border-amber-200">Belum Dibayar</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-medium inline-flex rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200">Tidak ada denda</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center text-slate-500">{{ $pengembalian->user?->name ?? $pengembalian->user_id }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2 flex-wrap">
                                        {{-- Tombol Bayar Denda (hanya jika ada denda & belum dibayar) --}}
                                        @if($pengembalian->denda > 0 && $pengembalian->status_denda === 'belum_dibayar')
                                            @php $dendaFormatted = number_format($pengembalian->denda, 0, ',', '.'); @endphp
                                            <form id="bayar-{{ $pengembalian->id }}" action="{{ route('pengembalian.bayarDenda', $pengembalian->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button type="button"
                                                    onclick="confirmBayarDenda('bayar-{{ $pengembalian->id }}', '{{ $dendaFormatted }}')"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors border border-emerald-200">
                                                    <i data-lucide="banknote" class="w-3.5 h-3.5"></i> Bayar Denda
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('pengembalian.edit', $pengembalian->id) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg transition-colors border border-amber-200">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                                        </a>
                                        <form id="del-pgb-{{ $pengembalian->id }}" action="{{ route('pengembalian.destroy', $pengembalian->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDelete('del-pgb-{{ $pengembalian->id }}', 'riwayat pengembalian ini')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors border border-rose-200">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-slate-500">
                                    <i data-lucide="check-circle" class="w-8 h-8 mx-auto mb-3 text-slate-300"></i>
                                    <p>Belum ada data pengembalian buku.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
