@extends('layout.master')

@section('title', 'Laporan Denda')
@section('header_title', 'Laporan Denda Siswa')

@section('content')
<div class="space-y-6">

    {{-- Flash message --}}
    @if(session('success'))
        <div class="p-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200">
            <span class="font-medium">Berhasil!</span> {{ session('success') }}
        </div>
    @endif

    {{-- Header & Filter --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-slate-500">Daftar siswa yang memiliki catatan denda peminjaman buku.</p>
        <form method="GET" action="{{ route('laporan.denda') }}" class="flex gap-2 items-center">
            <select name="status" onchange="this.form.submit()"
                class="px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Semua Denda</option>
                <option value="belum" {{ $statusFilter === 'belum' ? 'selected' : '' }}>Belum Dibayar</option>
                <option value="lunas" {{ $statusFilter === 'lunas' ? 'selected' : '' }}>Sudah Lunas</option>
            </select>
        </form>
    </div>

    {{-- Kartu Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-indigo-50 border border-indigo-200 flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-5 h-5 text-indigo-600"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Jumlah Siswa</p>
                <p class="text-2xl font-bold text-slate-900">{{ $jumlahSiswa }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-center shrink-0">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Belum Dibayar</p>
                <p class="text-xl font-bold text-rose-700">Rp {{ number_format($totalBelumDibayar, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center shrink-0">
                <i data-lucide="banknote" class="w-5 h-5 text-emerald-600"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Masuk (Dibayar)</p>
                <p class="text-xl font-bold text-emerald-700">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center shrink-0">
                <i data-lucide="receipt-text" class="w-5 h-5 text-amber-600"></i>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Catatan</p>
                <p class="text-2xl font-bold text-slate-900">{{ $data->count() }}</p>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-slate-700">Riwayat Denda Siswa</h2>
            <span class="text-xs text-slate-400">{{ $data->count() }} catatan ditemukan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs font-medium text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Siswa</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">Buku Dipinjam</th>
                        <th class="px-6 py-4 text-center">Tgl Seharusnya Kembali</th>
                        <th class="px-6 py-4 text-center">Tgl Dikembalikan</th>
                        <th class="px-6 py-4 text-center">Keterlambatan</th>
                        <th class="px-6 py-4 text-right">Denda (Rp)</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($data as $i => $item)
                        @php
                            $terlambat = \Carbon\Carbon::parse($item->tanggal_kembali)
                                ->diffInDays(\Carbon\Carbon::parse($item->tanggal_dikembalikan), false);
                            $terlambat = max(0, $terlambat);
                            $dendaAktif = $item->denda > 0;
                            $lunas = $item->status_denda === 'sudah_dibayar';
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 text-slate-400">{{ $i + 1 }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">
                                {{ $item->siswa?->nama ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-xs">
                                {{ $item->siswa?->kelas ?? '—' }}
                                @if($item->siswa?->jurusan)
                                    <span class="block text-slate-400">{{ $item->siswa->jurusan }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                <ul class="list-disc list-inside text-xs space-y-0.5">
                                    @foreach($item->bukus() as $buku)
                                        <li>{{ $buku->judul }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-center text-slate-500 text-xs">{{ $item->tanggal_kembali }}</td>
                            <td class="px-6 py-4 text-center text-xs font-medium
                                {{ $terlambat > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                {{ $item->tanggal_dikembalikan ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($terlambat > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i data-lucide="clock" class="w-3 h-3"></i>+{{ $terlambat }} hari
                                    </span>
                                @else
                                    <span class="text-slate-300 text-xs">Tepat waktu</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right font-bold">
                                @if($dendaAktif)
                                    <span class="text-rose-700">Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-slate-400 font-normal text-xs">—</span>
                                @endif
                                @if($item->denda_dibayar > 0)
                                    <span class="block text-xs font-normal text-emerald-600 mt-0.5">
                                        Lunas: Rp {{ number_format($item->denda_dibayar, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($lunas)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="check-circle" class="w-3 h-3"></i> Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-rose-100 text-rose-700 border border-rose-200">
                                        <i data-lucide="alert-circle" class="w-3 h-3"></i> Belum Bayar
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center text-slate-400">
                                <i data-lucide="check-circle-2" class="w-12 h-12 mx-auto mb-3 text-slate-200"></i>
                                <p class="font-medium">Tidak ada catatan denda ditemukan.</p>
                                <p class="text-xs mt-1">
                                    @if($statusFilter !== 'semua')
                                        Coba ubah filter di atas.
                                    @else
                                        Semua siswa bebas dari denda!
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($data->count() > 0)
                <tfoot class="bg-slate-50 border-t-2 border-slate-200">
                    <tr>
                        <td colspan="7" class="px-6 py-4 font-bold text-slate-700">Total</td>
                        <td class="px-6 py-4 text-right">
                            <span class="block font-bold text-rose-700">Rp {{ number_format($totalBelumDibayar, 0, ',', '.') }}</span>
                            <span class="block text-xs text-emerald-600 font-medium mt-0.5">+ Rp {{ number_format($totalDibayar, 0, ',', '.') }} lunas</span>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

</div>
@endsection
