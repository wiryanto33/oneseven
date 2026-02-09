<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Relasi ke User (User yang mereview)
            // cascadeOnDelete artinya jika user dihapus, reviewnya ikut terhapus
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Relasi ke Product (Produk yang direview)
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            // Rating bintang (1 - 5)
            $table->unsignedTinyInteger('rating');

            // Isi komentar
            $table->text('comment')->nullable();

            // Gambar testimoni (Opsional, jika user upload foto barang)
            $table->json('images')->nullable();

            // Status visible (Untuk moderasi admin, default tampil)
            $table->boolean('is_visible')->default(true);

            $table->timestamps();

            // OPSIONAL: Mencegah user mereview produk yang sama berkali-kali.
            // User hanya bisa update review lama, bukan buat baru.
            // Hapus baris ini jika user boleh review berkali-kali.
            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
