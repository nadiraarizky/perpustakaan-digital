<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi; 
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan Dashboard Utama Admin.
     * Mengambil statistik untuk widget dashboard.
     */
    public function index()
    {
        // Menghitung total buku terdaftar
        $totalBuku = Buku::count(); 

        // Menghitung peminjaman yang masih aktif (belum dikembalikan)
        $pinjamAktif = Transaksi::where('status', 'pinjam')->count();

        // Mengambil 5 buku terbaru untuk tabel ringkasan di dashboard
        $bukus = Buku::latest()->take(5)->get(); 

        return view('admin.dashboard', compact('bukus', 'totalBuku', 'pinjamAktif'));
    }

    /**
     * Menampilkan Halaman Katalog Buku (List Data Buku).
     * Dilengkapi fitur pencarian berdasarkan judul, penulis, atau penerbit.
     */
    public function dataBuku(Request $request)
    {
        $search = $request->input('search');

        $bukus = Buku::when($search, function ($query, $search) {
            return $query->where('judul', 'like', "%{$search}%")
                         ->orWhere('penulis', 'like', "%{$search}%")
                         ->orWhere('penerbit', 'like', "%{$search}%");
        })
        ->latest()
        ->get(); 

        return view('admin.buku_index', compact('bukus'));
    }

    /**
     * Menampilkan Halaman Form Tambah Buku Baru.
     */
    public function create()
    {
        return view('admin.buku_create');
    }

    /**
     * Menyimpan data buku baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric',
        ]);

        Buku::create($request->all());

        return redirect()->route('buku.index')->with('success', 'Selamat! Data buku berhasil disimpan ke katalog.');
    }

    /**
     * Menampilkan Form Edit Data Buku.
     */
    public function edit($id)
    {
        // Mencari data buku, jika tidak ada akan menampilkan error 404
        $buku = Buku::findOrFail($id);
        
        return view('admin.buku_edit', compact('buku'));
    }

    /**
     * Mengupdate data buku di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect()->route('buku.index')->with('success', 'Mantap! Data buku berhasil diperbarui.');
    }

    /**
     * Menghapus data buku dari sistem.
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        
        // Cek apakah buku sedang dipinjam sebelum dihapus (Opsional untuk keamanan data)
        $sedangDipinjam = Transaksi::where('buku_id', $id)->where('status', 'pinjam')->exists();
        
        if ($sedangDipinjam) {
            return redirect()->back()->with('error', 'Gagal! Buku tidak bisa dihapus karena sedang dipinjam.');
        }

        $buku->delete();

        return redirect()->back()->with('success', 'Buku berhasil dihapus dari sistem.');
    }
}