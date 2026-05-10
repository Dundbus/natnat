<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\User;

class PengembalianController extends Controller
{
    /**
     * Periksa dan perbarui denda yang belum dibayar.
     * Jika sudah 4 hari sejak tanggal_denda_terakhir, denda dikali 2 per siklus.
     */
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
        $data = Peminjaman::with(['siswa', 'user'])
                    ->where('status', 'dikembalikan')
                    ->orderBy('tanggal_dikembalikan', 'desc')
                    ->get();

        $this->updateDenda($data);

        return view('pengembalians.index', compact('data'));
    }

    public function create() {
        $siswas = Siswa::all();
        $bukus  = Buku::all();
        return view('pengembalians.tambahpengembalians', compact('siswas', 'bukus'));
    }

    public function store(Request $request) {
        $request->validate([
            'siswa_id'             => 'required|exists:siswas,id',
            'buku_id'              => 'required|array',
            'buku_id.*'            => 'exists:bukus,id',
            'tanggal_pinjam'       => 'required|date',
            'tanggal_kembali'      => 'required|date|after_or_equal:tanggal_pinjam',
            'tanggal_dikembalikan' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $tglKembali      = \Carbon\Carbon::parse($request->tanggal_kembali);
        $tglDikembalikan = \Carbon\Carbon::parse($request->tanggal_dikembalikan);

        $denda = 0;
        $bukus = Buku::whereIn('id', $request->buku_id)->get();
        if ($tglDikembalikan->greaterThan($tglKembali)) {
            $denda = abs($tglDikembalikan->diffInDays($tglKembali)) * 1000 * $bukus->count();
        }

        Peminjaman::create([
            'siswa_id'               => $request->siswa_id,
            'buku_ids'               => $request->buku_id,
            'user_id'                => auth()->id(), // selalu gunakan akun yang sedang login
            'tanggal_pinjam'         => $request->tanggal_pinjam,
            'tanggal_kembali'        => $request->tanggal_kembali,
            'tanggal_dikembalikan'   => $request->tanggal_dikembalikan,
            'denda'                  => $denda,
            'status'                 => 'dikembalikan',
            'status_denda'           => $denda > 0 ? 'belum_dibayar' : 'sudah_dibayar',
            'tanggal_denda_terakhir' => $denda > 0 ? $request->tanggal_dikembalikan : null,
        ]);

        foreach ($bukus as $buku) {
            $buku->increment('stok');
        }

        return redirect()->route('pengembalian.index')->with('success', 'Data pengembalian berhasil ditambahkan.');
    }

    public function edit($id) {
        $pengembalian  = Peminjaman::where('status', 'dikembalikan')->findOrFail($id);
        $siswas        = Siswa::all();
        $bukus         = Buku::all();
        $selectedBukus = $pengembalian->bukus(); // Koleksi buku yang sudah dipilih
        return view('pengembalians.editpengembalians', compact('pengembalian', 'siswas', 'bukus', 'selectedBukus'));
    }

    public function update(Request $request, $id) {
        $pengembalian = Peminjaman::where('status', 'dikembalikan')->findOrFail($id);

        $request->validate([
            'siswa_id'             => 'required|exists:siswas,id',
            'tanggal_pinjam'       => 'required|date',
            'tanggal_kembali'      => 'required|date|after_or_equal:tanggal_pinjam',
            'tanggal_dikembalikan' => 'required|date|after_or_equal:tanggal_pinjam',
            'denda'                => 'required|numeric|min:0',
            'status_denda'         => 'required|in:sudah_dibayar,belum_dibayar',
        ]);

        $sudahDibayar = $request->status_denda === 'sudah_dibayar';

        $pengembalian->update([
            'siswa_id'               => $request->siswa_id,
            // user_id tidak diubah, tetap memakai petugas yang pertama kali menginput
            'tanggal_pinjam'         => $request->tanggal_pinjam,
            'tanggal_kembali'        => $request->tanggal_kembali,
            'tanggal_dikembalikan'   => $request->tanggal_dikembalikan,
            'denda'                  => $sudahDibayar ? 0 : $request->denda,
            'denda_dibayar'          => $sudahDibayar ? ($request->denda > 0 ? $request->denda : $pengembalian->denda_dibayar) : 0,
            'status_denda'           => $request->status_denda,
            'tanggal_denda_terakhir' => $sudahDibayar ? null : ($pengembalian->tanggal_denda_terakhir ?? now()->toDateString()),
        ]);

        return redirect()->route('pengembalian.index')->with('success', 'Data pengembalian berhasil diupdate.');
    }

    /**
     * Tandai denda sebagai lunas dan reset nominal ke 0.
     */
    public function bayarDenda($id) {
        $pengembalian = Peminjaman::where('status', 'dikembalikan')->findOrFail($id);
        $pengembalian->update([
            'denda_dibayar'          => $pengembalian->denda_dibayar + $pengembalian->denda,
            'denda'                  => 0,
            'status_denda'           => 'sudah_dibayar',
            'tanggal_denda_terakhir' => null,
        ]);

        return redirect()->route('pengembalian.index')->with('success', 'Denda berhasil dibayar dan dicatat sebagai lunas.');
    }

    public function destroy($id) {
        $pengembalian = Peminjaman::where('status', 'dikembalikan')->findOrFail($id);
        foreach ($pengembalian->bukus() as $buku) {
            $buku->decrement('stok');
        }
        $pengembalian->delete();

        return redirect()->route('pengembalian.index')->with('success', 'Data pengembalian dihapus.');
    }
}
