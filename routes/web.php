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
| Public & Auth Logic
|--------------------------------------------------------------------------
*/

Route::get('/', function () { 
    return view('welcome'); 
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Logic Redirect Dashboard berdasarkan Role
    Route::get('/dashboard', function () {
        $role = strtolower(auth()->user()->role);
        if ($role === 'admin' || $role === 'petugas') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    /*
    |----------------------------------------------------------------------
    | ADMIN SECTION (Prefix: admin)
    |----------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [BukuController::class, 'index'])->name('admin.dashboard');

        // Manajemen Buku
        Route::controller(BukuController::class)->group(function () {
            Route::get('/buku', 'dataBuku')->name('buku.index');
            Route::get('/buku/tambah', 'create')->name('buku.create');
            Route::post('/buku/simpan', 'store')->name('buku.store');
            Route::get('/buku/{id}/edit', 'edit')->name('buku.edit');
            Route::put('/buku/{id}', 'update')->name('buku.update');
            Route::delete('/buku/{id}', 'destroy')->name('buku.destroy');
        });

        // Manajemen Anggota
        Route::controller(AnggotaController::class)->group(function () {
            Route::get('/anggota', 'index')->name('anggota.index');
            Route::get('/anggota/tambah', 'create')->name('anggota.create');
            Route::post('/anggota/simpan', 'store')->name('anggota.store');
            Route::get('/anggota/{id}/edit', 'edit')->name('anggota.edit');
            Route::put('/anggota/{id}', 'update')->name('anggota.update');
            Route::delete('/anggota/{id}', 'destroy')->name('anggota.destroy');
        });

        // Manajemen Transaksi & Pengembalian
        Route::controller(TransaksiController::class)->group(function () {
            // Data Peminjaman Aktif
            Route::get('/transaksi', 'index')->name('transaksi.index');
            Route::get('/transaksi/tambah', 'create')->name('transaksi.create');
            Route::post('/transaksi/simpan', 'store')->name('transaksi.store');
            Route::get('/transaksi/{id}/edit', 'edit')->name('transaksi.edit'); 
            Route::put('/transaksi/{id}/update', 'update')->name('transaksi.update');
            Route::delete('/transaksi/{id}', 'destroy')->name('transaksi.destroy');
            
            // Logika Pengembalian
            Route::put('/transaksi/{id}/kembali', 'kembalikan')->name('transaksi.kembali');
            Route::get('/pengembalian', 'riwayatKembali')->name('transaksi.pengembalian');
        });

        // Laporan & Cetak PDF
        Route::controller(LaporanController::class)->group(function () {
            Route::get('/laporan', 'index')->name('laporan.index');
            Route::get('/laporan/download', 'downloadPDF')->name('laporan.download'); // Route download PDF
        });
    });

    /*
    |----------------------------------------------------------------------
    | USER SECTION
    |----------------------------------------------------------------------
    */
    Route::prefix('user')->name('user.')->group(function () {
        Route::controller(UserController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('dashboard');
            Route::get('/peminjaman', 'katalog')->name('peminjaman');
            Route::post('/peminjaman/{id}', 'pinjam')->name('pinjam.store');
            Route::get('/pengembalian', 'riwayat')->name('pengembalian');
            Route::put('/pengembalian/{id}', 'kembalikan')->name('kembali.store');
        });
    });

    /*
    |----------------------------------------------------------------------
    | PROFILE SECTION
    |----------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';