<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan statistik dan riwayat transaksi di browser.
     */
    public function index()
    {
        // 1. Menghitung Statistik untuk Dashboard Laporan
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $pinjamAktif = Transaksi::where('status', 'pinjam')->count();
        $totalKembali = Transaksi::where('status', 'kembali')->count();

        // 2. Ambil data transaksi dengan Eager Loading (Optimasi Query)
        $transaksi = Transaksi::with(['anggota', 'buku'])
                    ->latest()
                    ->get();

        // 3. Mengirim data ke view utama (resources/views/admin/laporan.blade.php)
        return view('admin.laporan', compact(
            'totalBuku', 
            'totalAnggota', 
            'pinjamAktif', 
            'totalKembali',
            'transaksi'
        ));
    }

    /**
     * Generate dan Download Laporan dalam bentuk PDF secara otomatis.
     */
    public function downloadPDF()
    {
        // 1. Persiapkan data yang akan ditampilkan di dalam PDF
        // Mengambil relasi anggota dan buku agar tidak error 'Attempt to read property on null'
        $transaksi = Transaksi::with(['anggota', 'buku'])->latest()->get();
        
        $data = [
            'totalBuku'    => Buku::count(),
            'totalAnggota' => Anggota::count(),
            'pinjamAktif'  => Transaksi::where('status', 'pinjam')->count(),
            'totalKembali' => Transaksi::where('status', 'kembali')->count(),
            'transaksi'    => $transaksi,
            'tglCetak'     => date('d/m/Y'),
        ];

        // 2. Memuat view khusus PDF
        // Menggunakan sintaks 'admin/laporan_pdf' untuk memastikan path terbaca di OS Windows
        $pdf = Pdf::loadView('admin/laporan_pdf', $data);
        
        // 3. Atur format kertas (A4 Portrait adalah standar laporan formal)
        $pdf->setPaper('a4', 'portrait');

        // 4. Download file dengan nama yang rapi
        return $pdf->download('Laporan-Perpustakaan-' . date('Y-m-d') . '.pdf');
    }
}