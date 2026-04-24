<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Buku;
use App\Models\Transaksi;

class UserController extends Controller
{
    /**
     * Dashboard User: Menampilkan jumlah buku yang sedang dipinjam
     */
    public function index()
    {
        $userId = Auth::id();
        $jumlahPinjaman = Transaksi::where('anggota_id', $userId)
                                    ->where('status', 'pinjam') 
                                    ->count();
        
        return view('user.dashboard', compact('jumlahPinjaman'));
    }

    /**
     * Katalog: Menampilkan buku & fitur pencarian
     */
    public function katalog(Request $request)
    {
        $query = Buku::query();
        
        if ($request->filled('cari')) {
            $query->where('judul', 'like', "%" . $request->cari . "%")
                  ->orWhere('penulis', 'like', "%" . $request->cari . "%");
        }

        $buku = $query->latest()->get();
        return view('user.peminjaman', compact('buku'));
    }

    /**
     * Proses Pinjam: Menyimpan data ke tabel transaksi
     */
    public function pinjam($id)
    {
        $userId = Auth::id();

        // Validasi: Cek apakah user sudah meminjam buku ini dan belum kembali
        $cek = Transaksi::where('anggota_id', $userId)
                        ->where('buku_id', $id)
                        ->where('status', 'pinjam')
                        ->first();

        if ($cek) {
            return back()->with('error', 'Anda sedang meminjam buku ini!');
        }
        
        // Simpan data transaksi
        Transaksi::create([
            'anggota_id' => $userId,
            'buku_id'    => $id,
            'tgl_pinjam' => now(),
            'status'     => 'pinjam'
        ]);

        return redirect()->route('user.pengembalian')->with('success', 'Buku berhasil dipinjam!');
    }

    /**
     * Riwayat: Menampilkan daftar buku yang dipinjam (Halaman Pengembalian)
     */
    public function riwayat()
    {
        $userId = Auth::id();
        $riwayat = Transaksi::where('anggota_id', $userId)
                            ->with('buku') 
                            ->latest()
                            ->get();

        return view('user.pengembalian', compact('riwayat'));
    }
}