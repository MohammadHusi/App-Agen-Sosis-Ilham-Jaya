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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category_slug')->default('sosis-bakar');
            $table->string('category_name')->nullable();
            $table->string('weight')->nullable(); // e.g. '1000 gram', '500g (Isi 6)'
            $table->decimal('regular_price', 12, 2)->default(0);
            $table->decimal('promo_price', 12, 2)->default(0);
            $table->string('wholesale_note')->nullable(); // e.g. 'Grosir @Rp 42.000 (min 5)'
            $table->string('temp_badge')->default('-18°C Frost');
            $table->string('highlight_badge')->nullable(); // e.g. 'Best Seller', 'Keju Gurih'
            $table->string('stock_badge')->default('Ready Stock'); // e.g. 'Ready 42 Pack', 'Stok Melimpah'
            $table->string('stock_status')->default('ready'); // ready, low, restock
            $table->decimal('rating', 3, 1)->default(4.9);
            $table->integer('review_count')->default(100);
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
        Schema::dropIfExists('products');
    }
};
