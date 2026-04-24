<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'anggota_id', 
        'buku_id', 
        'tgl_pinjam', 
        'tgl_kembali', 
        'status'
    ];

    /**
     * Relasi ke Model Anggota
     * Menghubungkan kolom anggota_id di tabel transaksis ke id di tabel anggotas.
     */
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    /**
     * Relasi ke Model Buku
     * Menghubungkan kolom buku_id di tabel transaksis ke id di tabel bukus.
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}