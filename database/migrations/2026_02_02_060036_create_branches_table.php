<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // Nama Cabang (misal: OneSeven Jakarta)
            $table->text('address');             // Alamat Lengkap
            $table->string('phone')->nullable(); // Nomor Telepon/WA
            $table->string('image')->nullable(); // Foto Toko
            $table->text('map_url')->nullable(); // Link Google Maps (Opsional, untuk tombol "Petunjuk Arah")
            $table->boolean('is_active')->default(true); // Untuk menyembunyikan cabang jika tutup
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
