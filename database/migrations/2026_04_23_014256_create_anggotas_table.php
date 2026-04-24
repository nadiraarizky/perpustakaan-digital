<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            // Tambahkan kolom identitas sesuai kebutuhan aplikasi perpustakaan
            $table->string('nim')->unique(); // Nomor Induk Mahasiswa/Anggota
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('jurusan')->nullable();
            $table->string('no_telp')->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};