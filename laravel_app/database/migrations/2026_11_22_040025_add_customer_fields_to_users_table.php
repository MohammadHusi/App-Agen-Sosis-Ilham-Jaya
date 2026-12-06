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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('customer_type')->default('eceran')->after('phone'); // eceran, warung_mitra, cafe
            $table->text('address')->nullable()->after('customer_type');
            $table->string('role')->default('customer')->after('address'); // customer, admin
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'customer_type', 'address', 'role']);
        });
    }
};
