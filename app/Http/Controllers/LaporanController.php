<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;

class LaporanController extends Controller
{
    public function denda(Request $request)
    {
        $statusFilter = $request->input('status', 'semua'); // semua | belum | lunas

        $query = Peminjaman::with(['siswa', 'user'])
            ->where('status', 'dikembalikan')
            ->where(function ($q) {
                $q->where('denda', '>', 0)
                  ->orWhere('denda_dibayar', '>', 0);
            })
            ->orderBy('tanggal_dikembalikan', 'desc');

        if ($statusFilter === 'belum') {
            $query->where('status_denda', 'belum_dibayar')->where('denda', '>', 0);
        } elseif ($statusFilter === 'lunas') {
            $query->where('status_denda', 'sudah_dibayar');
        }

        $data = $query->get();

        $totalDenda        = $data->sum('denda');
        $totalDibayar      = $data->sum('denda_dibayar');
        $totalBelumDibayar = $data->where('status_denda', 'belum_dibayar')->sum('denda');
        $jumlahSiswa       = $data->pluck('siswa_id')->unique()->count();

        return view('laporan.denda', compact(
            'data',
            'totalDenda',
            'totalDibayar',
            'totalBelumDibayar',
            'jumlahSiswa',
            'statusFilter'
        ));
    }
}
