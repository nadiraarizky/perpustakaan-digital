<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar transaksi (Riwayat)
     */
    public function index()
    {
        // Menggunakan eager loading untuk performa yang lebih baik
        $transaksis = Transaksi::with(['buku', 'anggota'])->latest()->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    /**
     * Menampilkan form tambah peminjaman
     * Perbaikan: Nama variabel disesuaikan menjadi jamak ($bukus, $anggotas)
     */
    public function create()
    {
        $bukus = Buku::where('stok', '>', 0)->get();
        $anggotas = Anggota::all();
        
        return view('admin.transaksi.create', compact('bukus', 'anggotas'));
    }

    /**
     * Menyimpan data peminjaman baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id'    => 'required|exists:bukus,id',
            'tgl_pinjam' => 'required|date',
        ]);

        Transaksi::create([
            'anggota_id' => $request->anggota_id,
            'buku_id'    => $request->buku_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'status'     => 'pinjam',
        ]);

        // Logika pengurangan stok buku
        $buku = Buku::find($request->buku_id);
        if ($buku) {
            $buku->decrement('stok');
        }

        return redirect()->route('transaksi.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    /**
     * Menampilkan form edit transaksi
     * Perbaikan: Nama variabel disesuaikan menjadi jamak ($bukus, $anggotas)
     */
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $bukus = Buku::all(); 
        $anggotas = Anggota::all();
        
        return view('admin.transaksi.edit', compact('transaksi', 'bukus', 'anggotas'));
    }

    /**
     * Memproses update data transaksi
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id'    => 'required|exists:bukus,id',
            'tgl_pinjam' => 'required|date',
            'status'     => 'required|in:pinjam,kembali'
        ]);

        $transaksi = Transaksi::findOrFail($id);
        
        // Logika stok jika status berubah dari pinjam ke kembali secara manual via edit
        if ($transaksi->status == 'pinjam' && $request->status == 'kembali') {
            $buku = Buku::find($request->buku_id);
            $buku->increment('stok');
            $transaksi->tgl_kembali = Carbon::now();
        }

        $transaksi->update([
            'anggota_id' => $request->anggota_id,
            'buku_id'    => $request->buku_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'status'     => $request->status,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Data transaksi berhasil diperbarui.');
    }

    /**
     * Menampilkan riwayat pengembalian
     */
    public function riwayatKembali()
    {
        $transaksis = Transaksi::with(['buku', 'anggota'])
            ->where('status', 'kembali')
            ->latest()
            ->get();
        return view('admin.transaksi.pengembalian', compact('transaksis'));
    }

    /**
     * Proses cepat mengembalikan buku (Tombol Kembali)
     */
    public function kembalikan($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        if ($transaksi->status == 'pinjam') {
            $transaksi->update([
                'status' => 'kembali',
                'tgl_kembali' => Carbon::now()
            ]);

            // Tambah stok buku kembali
            $buku = Buku::find($transaksi->buku_id);
            if ($buku) {
                $buku->increment('stok');
            }

            return redirect()->back()->with('success', 'Buku telah berhasil dikembalikan.');
        }

        return redirect()->back()->with('error', 'Buku sudah dalam status kembali.');
    }

    /**
     * Menghapus transaksi
     */
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->back()->with('success', 'Data transaksi berhasil dihapus.');
    }
}