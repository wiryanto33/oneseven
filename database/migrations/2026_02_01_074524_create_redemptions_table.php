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
        Schema::create('redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // PERBAIKAN: Tambahkan ->nullable() sebelum ->constrained()
            $table->foreignId('reward_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique(); // Kode unik penukaran
            $table->integer('points_spent');
            $table->enum('status', ['pending', 'approved', 'rejected', 'shipped'])->default('pending');
            $table->text('admin_note')->nullable(); // Catatan admin (misal: No Resi hadiah)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('redemptions');
    }
};
