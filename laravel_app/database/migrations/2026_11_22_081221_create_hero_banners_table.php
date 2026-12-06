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
        Schema::create('hero_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('tagline')->nullable(); // e.g. 'Freezer IoT: -19.1°C'
            $table->string('badge_top_right')->nullable(); // e.g. 'Diskon Grosir s/d 35%'
            $table->string('badge_type')->nullable(); // e.g. 'Best Seller', 'Premium', 'Renyah'
            $table->string('rating_text')->default('4.9 • 850+ Mitra Warung');
            $table->decimal('price', 12, 2)->default(0);
            $table->text('image_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_banners');
    }
};
