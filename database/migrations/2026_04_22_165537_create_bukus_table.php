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
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');            // Judul Buku
            $table->string('penulis');          // Nama Penulis
            $table->string('penerbit');         // Nama Penerbit
            $table->integer('tahun_terbit');    // Tahun Terbit
            $table->text('deskripsi')->nullable(); // Deskripsi (boleh kosong)
            $table->integer('stok')->default(0);   // Jumlah stok buku
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};