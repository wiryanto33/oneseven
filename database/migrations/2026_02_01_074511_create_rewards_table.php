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
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('points_required'); // Poin yang dibutuhkan
            $table->string('badge_label')->nullable(); // Label: "Limited", "Best Value"
            $table->decimal('min_purchase_requirement', 12, 2)->default(0); // Syarat min. belanja (sesuai request)
            $table->integer('stock')->default(0); // Stok hadiah
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
