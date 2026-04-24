<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggotas', function (Blueprint $blueprint) {
            // Menambahkan kolom baru setelah nama
            $blueprint->string('email')->unique()->after('nama');
            $blueprint->string('password')->after('email');
            $blueprint->string('role')->default('Peminjam')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('anggotas', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['email', 'password', 'role']);
        });
    }
};