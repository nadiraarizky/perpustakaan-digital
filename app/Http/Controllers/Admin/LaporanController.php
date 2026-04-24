<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota; // Gunakan Model Anggota jika User dan Anggota dipisah
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        // Statistik
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count(); // Hitung dari model Anggota
        $pinjamAktif = Transaksi::where('status', 'pinjam')->count();

        // Ambil transaksi dengan relasi 'user' (yang tadi sudah diperbaiki di Model)
        $transaksi = Transaksi::with(['user', 'buku'])
                    ->latest()
                    ->get();

        return view('admin.laporan', compact(
            'totalBuku', 
            'totalAnggota', 
            'pinjamAktif', 
            'transaksi'
        ));
    }
}