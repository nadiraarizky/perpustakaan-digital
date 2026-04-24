<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'transaksis';

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'anggota_id', 
        'buku_id', 
        'tgl_pinjam', 
        'tgl_kembali', 
        'status'
    ];

    /**
     * Relasi ke Model Anggota
     * Diperbaiki: Menggunakan Anggota::class agar sinkron dengan LaporanController
     * dan database yang mengelola tabel 'anggotas'.
     */
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    /**
     * Relasi ke Model Buku
     * Memastikan data buku (judul, penulis) muncul di halaman riwayat.
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    /**
     * Scope untuk mempermudah filter status (Opsional namun sangat berguna)
     */
    public function scopePinjam($query)
    {
        return $query->where('status', 'pinjam');
    }

    public function scopeKembali($query)
    {
        return $query->where('status', 'kembali');
    }
}