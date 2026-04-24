<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'bukus';

    // Kolom yang boleh diisi secara masal
    protected $fillable = [
        'judul',
        'penulis', // Pastikan menggunakan 'penulis' agar sesuai dengan controller dan database
        'penerbit',
        'tahun_terbit',
        'deskripsi',
        'stok',
    ];

    /**
     * Relasi ke Model Transaksi
     * Satu buku bisa memiliki banyak riwayat transaksi peminjaman.
     */
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'buku_id');
    }
}