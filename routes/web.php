<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\LaporanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () { 
    return view('welcome'); 
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    
    /**
     * 1. Logic Redirect Dashboard berdasarkan Role
     * Mengarahkan user ke dashboard yang tepat setelah login
     */
    Route::get('/dashboard', function () {
        $role = strtolower(auth()->user()->role);
        
        if ($role === 'admin' || $role === 'petugas') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    /*
    |----------------------------------------------------------------------
    | Admin & Petugas Management (Prefix: admin)
    |----------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        // Dashboard Utama Admin/Petugas
        Route::get('/dashboard', [BukuController::class, 'index'])->name('admin.dashboard');

        // --- MANAJEMEN BUKU ---
        Route::get('/buku', [BukuController::class, 'dataBuku'])->name('buku.index');
        Route::get('/buku/tambah', [BukuController::class, 'create'])->name('buku.create');
        Route::post('/buku/simpan', [BukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');

        // --- MANAJEMEN ANGGOTA ---
        Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
        Route::get('/anggota/tambah', [AnggotaController::class, 'create'])->name('anggota.create');
        Route::post('/anggota/simpan', [AnggotaController::class, 'store'])->name('anggota.store');
        Route::get('/anggota/{id}', [AnggotaController::class, 'show'])->name('anggota.show');
        Route::get('/anggota/{id}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit');
        Route::put('/anggota/{id}', [AnggotaController::class, 'update'])->name('anggota.update');
        Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');

        // --- MANAJEMEN TRANSAKSI (CRUD Transaksi) ---
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/tambah', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi/simpan', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::put('/transaksi/{id}/kembali', [TransaksiController::class, 'kembalikan'])->name('transaksi.kembali');
        Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

        // --- FITUR LAPORAN ---
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });

    /*
    |----------------------------------------------------------------------
    | User/Siswa Management (Prefix: user)
    |----------------------------------------------------------------------
    */
    Route::prefix('user')->name('user.')->group(function () {
        // Dashboard Utama Siswa
        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
        
        // Fitur Peminjaman (Katalog Buku & Pencarian)
        Route::get('/peminjaman', [UserController::class, 'katalog'])->name('peminjaman');
        
        // Aksi Simpan Pinjaman (Saat klik tombol "Pinjam Buku Sekarang")
        Route::post('/peminjaman/{id}', [UserController::class, 'pinjam'])->name('pinjam.store');
        
        // Fitur Pengembalian (Riwayat Peminjaman Buku)
        Route::get('/pengembalian', [UserController::class, 'riwayat'])->name('pengembalian');
    });

    /*
    |----------------------------------------------------------------------
    | Profile Management
    |----------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';