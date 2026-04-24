<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anggota extends Authenticatable 
{
    use HasFactory, Notifiable;

    protected $table = 'anggotas'; // Memastikan tabel yang dipakai benar

    protected $fillable = [
        'nama', 
        'email', 
        'password', 
        'role',
        'nim', 
        'jenis_kelamin', 
        'jurusan',
        'no_telp',
        'alamat'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
}