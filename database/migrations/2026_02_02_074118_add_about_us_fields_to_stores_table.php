<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('tagline')->nullable()->after('name');
            $table->string('cover_image')->nullable()->after('image');
            $table->string('contact_email')->nullable()->after('whatsapp'); // Email publik untuk 'About Us'
            $table->string('opening_hours')->nullable()->after('address');
            $table->text('map_embed')->nullable()->after('opening_hours'); // Text karena iframe panjang

            // Social Media
            $table->string('link_instagram')->nullable();
            $table->string('link_facebook')->nullable();
            $table->string('link_tiktok')->nullable();
            $table->string('link_shopee')->nullable();
            $table->string('link_tokopedia')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn([
                'tagline',
                'cover_image',
                'contact_email',
                'opening_hours',
                'map_embed',
                'link_instagram',
                'link_facebook',
                'link_tiktok',
                'link_shopee',
                'link_tokopedia'
            ]);
        });
    }
};
