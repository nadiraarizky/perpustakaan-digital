<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // 1. Menampilkan Semua Daftar Peminjaman
    public function index()
    {
        // Mengambil data transaksi beserta data anggota dan buku (Eager Loading)
        $transaksis = Transaksi::with(['anggota', 'buku'])->latest()->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    // 2. Menampilkan Form Peminjaman Baru
    public function create()
    {
        $anggotas = Anggota::all();
        $bukus = Buku::all();
        return view('admin.transaksi.create', compact('anggotas', 'bukus'));
    }

    // 3. Menyimpan Data Peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required',
            'buku_id' => 'required',
            'tgl_pinjam' => 'required|date',
        ]);

        Transaksi::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'status' => 'pinjam',
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Buku berhasil dipinjam!');
    }

    // 4. Proses Pengembalian Buku
    public function kembalikan($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        $transaksi->update([
            'tgl_kembali' => now(), // Otomatis isi tanggal hari ini
            'status' => 'kembali',
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Buku telah dikembalikan!');
    }

    // 5. Hapus Riwayat Transaksi
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Riwayat transaksi dihapus!');
    }
}