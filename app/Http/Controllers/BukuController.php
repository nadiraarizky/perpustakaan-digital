<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi; 
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan Dashboard Utama.
     */
    public function index()
    {
        $totalBuku = Buku::count(); 
        $pinjamAktif = Transaksi::where('status', 'pinjam')->count();
        $bukus = Buku::latest()->take(5)->get(); 

        return view('admin.dashboard', compact('bukus', 'totalBuku', 'pinjamAktif'));
    }

    /**
     * Menampilkan Halaman Katalog Buku dengan Fitur Pencarian.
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
     * Menampilkan Halaman Form Tambah Buku.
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

        return redirect()->route('buku.index')->with('success_tambah', 'Selamat! Data buku berhasil disimpan ke katalog.');
    }

    // --- TAMBAHKAN KODE DI BAWAH INI ---

    /**
     * Menampilkan Form Edit Buku.
     */
    public function edit($id)
    {
        // Mencari data buku, jika tidak ada akan error 404
        $buku = Buku::findOrFail($id);
        
        // Pastikan nama view ini sesuai dengan file blade edit kamu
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

    // --- AKHIR KODE BARU ---

    /**
     * Menghapus data buku.
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->back()->with('success', 'Buku berhasil dihapus dari sistem.');
    }
}