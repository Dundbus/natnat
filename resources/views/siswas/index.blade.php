@extends('layout.master')

@section('title', 'Data Siswa')
@section('header_title', 'Data Siswa')

@section('content')
    <div class="space-y-6">
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 relative" role="alert">
                <span class="font-medium">Berhasil!</span> {{ session('success') }}
            </div>
        @endif
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <p class="text-slate-500">Kelola data siswa perpustakaan di halaman ini.</p>
            <a href="{{ route('siswa.create') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition-colors rounded-xl bg-indigo-600 hover:bg-indigo-700">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Siswa
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs font-medium text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-6 py-4">No</th>
                            <th scope="col" class="px-6 py-4">Nama Lengkap</th>
                            <th scope="col" class="px-6 py-4">NIS</th>
                            <th scope="col" class="px-6 py-4">Kelas</th>
                            <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($data as $index => $siswa)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $siswa->nama }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $siswa->nis }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $parts    = explode(' ', $siswa->kelas, 3);
                                        $jurusan  = $parts[1] ?? '';
                                        $badgeClass = match($jurusan) {
                                            'PPLG' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'DKV'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'TJKT' => 'bg-orange-50 text-orange-700 border-orange-200',
                                            'BD'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            default => 'bg-slate-50 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold border {{ $badgeClass }}">
                                        {{ $siswa->kelas }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('siswa.edit', $siswa->id) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg transition-colors border border-amber-200">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                                        </a>
                                        <form id="del-siswa-{{ $siswa->id }}" action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDelete('del-siswa-{{ $siswa->id }}', '{{ addslashes($siswa->nama) }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors border border-rose-200">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                    <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-3 text-slate-300"></i>
                                    <p>Belum ada data siswa.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
