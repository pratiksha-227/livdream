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
        Schema::table('productimgs', function (Blueprint $table) {
            $table->boolean('low_stock')->default(false);
            $table->boolean('back_order')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productimgs', function (Blueprint $table) {
            $table->dropColumn(['low_stock', 'back_order']);
        });
    }
};
