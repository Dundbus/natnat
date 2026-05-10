<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\User;

class PeminjamanController extends Controller
{
    private function updateDenda($peminjamans) {
        $now = \Carbon\Carbon::now()->startOfDay();
        foreach ($peminjamans as $item) {
            if ($item->denda > 0 && $item->status_denda === 'belum_dibayar') {
                $last = $item->tanggal_denda_terakhir
                    ? \Carbon\Carbon::parse($item->tanggal_denda_terakhir)->startOfDay()
                    : \Carbon\Carbon::parse($item->tanggal_dikembalikan)->startOfDay();

                $diff = $last->diffInDays($now, false);

                if ($diff >= 4) {
                    $cycles = (int) floor($diff / 4);
                    $new_denda = $item->denda;
                    for ($i = 0; $i < $cycles; $i++) {
                        $new_denda *= 2; // denda dikali 2 tiap 4 hari
                    }
                    $item->denda = (int) $new_denda;
                    $item->tanggal_denda_terakhir = $last->addDays($cycles * 4)->toDateString();
                    $item->save();
                }
            }
        }
    }

    public function index() {
        $peminjamans = Peminjaman::with(['siswa', 'user'])
                    ->where('status', 'dipinjam')
                    ->orderBy('tanggal_pinjam', 'desc')
                    ->get();
                    
        $pengembalians = Peminjaman::with(['siswa', 'user'])
                    ->where('status', 'dikembalikan')
                    ->orderBy('tanggal_dikembalikan', 'desc')
                    ->get();

        $this->updateDenda($pengembalians);

        return view('peminjamans.index', compact('peminjamans', 'pengembalians'));
    }

    public function create() {
        $siswas = Siswa::all();
        $bukus = Buku::orderByDesc('stok')->get(); // semua buku, stok habis di bawah
        return view('peminjamans.tambahpeminjamans', compact('siswas', 'bukus'));
    }

    public function store(Request $request) {
        $request->validate([
            'siswa_id'      => 'required|exists:siswas,id',
            'buku_id'       => 'required|array',
            'buku_id.*'     => 'exists:bukus,id',
            'tanggal_pinjam'=> 'required|date',
            'jangka_waktu'  => 'required|integer|min:1|max:30',
            'status'        => 'required|in:dipinjam,dikembalikan',
        ]);

        $tanggal_pinjam = $request->tanggal_pinjam;
        $tanggal_kembali = \Carbon\Carbon::parse($tanggal_pinjam)->addDays((int) $request->jangka_waktu)->toDateString();

        // Validasi stok semua buku terlebih dahulu
        $bukus = Buku::whereIn('id', $request->buku_id)->get();
        
        if ($request->status == 'dipinjam') {
            foreach ($bukus as $buku) {
                if ($buku->stok < 1) {
                    return back()->withInput()->withErrors(['buku_id' => "Stok buku {$buku->judul} habis."]);
                }
            }
            // Jika semua stok aman, kurangi stoknya
            foreach ($bukus as $buku) {
                $buku->decrement('stok');
            }
        }

        // Cukup buat SATU record saja
        Peminjaman::create([
            'siswa_id'       => $request->siswa_id,
            'buku_ids'       => $request->buku_id,
            'user_id'        => auth()->id(), // selalu gunakan akun yang sedang login
            'tanggal_pinjam' => $tanggal_pinjam,
            'tanggal_kembali'=> $tanggal_kembali,
            'status'         => $request->status,
        ]);
        
        return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman berhasil ditambahkan');
    }

    public function edit(Peminjaman $peminjaman) {
        $siswas = Siswa::all();
        $bukus = Buku::all();
        return view('peminjamans.editpeminjamans', compact('peminjaman', 'siswas', 'bukus'));
    }

    public function update(Request $request, Peminjaman $peminjaman) {
        $isDikembalikan = $request->status === 'dikembalikan';

        $request->validate([
            'siswa_id'             => 'required|exists:siswas,id',
            'tanggal_pinjam'       => 'required|date',
            'tanggal_kembali'      => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'               => 'required|in:dipinjam,dikembalikan',
            'tanggal_dikembalikan' => $isDikembalikan ? 'required|date|after_or_equal:tanggal_pinjam' : 'nullable|date',
        ]);

        $oldStatus = $peminjaman->status;
        $newStatus = $request->status;
        $bukus = $peminjaman->bukus();
        $data = $request->except(['buku_id', 'user_id']); // user_id tidak boleh berubah

        // Jika pengguna memilih ulang buku lewat multi-select, update buku_ids
        if ($request->has('buku_id') && is_array($request->buku_id)) {
            $data['buku_ids'] = $request->buku_id;
            // Gunakan koleksi buku terbaru untuk hitung denda / stok
            $bukus = \App\Models\Buku::whereIn('id', $request->buku_id)->get();
        }

        if ($oldStatus == 'dipinjam' && $newStatus == 'dikembalikan') {
            foreach ($bukus as $buku) {
                $buku->increment('stok');
            }
            $data['tanggal_dikembalikan'] = $request->tanggal_dikembalikan;
            
            $tglKembali = \Carbon\Carbon::parse($peminjaman->tanggal_kembali);
            $tglDikembalikan = \Carbon\Carbon::parse($data['tanggal_dikembalikan']);
            
            if ($tglDikembalikan->greaterThan($tglKembali)) {
                $diffDays = abs($tglDikembalikan->diffInDays($tglKembali));
                $data['denda'] = $diffDays * 1000 * $bukus->count(); // denda per buku
                $data['status_denda'] = 'belum_dibayar';
                $data['tanggal_denda_terakhir'] = $data['tanggal_dikembalikan'];
            } else {
                $data['denda'] = 0;
                $data['status_denda'] = 'sudah_dibayar';
                $data['tanggal_denda_terakhir'] = null;
            }
        } elseif ($oldStatus == 'dikembalikan' && $newStatus == 'dipinjam') {
            foreach ($bukus as $buku) {
                if ($buku->stok < 1) {
                    return back()->withInput()->withErrors(['status' => 'Gagal mengubah status: Stok salah satu buku habis.']);
                }
            }
            foreach ($bukus as $buku) {
                $buku->decrement('stok');
            }
            $data['tanggal_dikembalikan'] = null;
            $data['denda'] = 0;
            $data['status_denda'] = 'sudah_dibayar';
            $data['tanggal_denda_terakhir'] = null;
        }

        $peminjaman->update($data);
        return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman berhasil diupdate');
    }

    public function destroy(Peminjaman $peminjaman) {
        if ($peminjaman->status == 'dipinjam') {
            foreach ($peminjaman->bukus() as $buku) {
                $buku->increment('stok');
            }
        }
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman dihapus');
    }
}
