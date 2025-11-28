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
        Schema::table('productdetails', function (Blueprint $table) {
            // Make category_id nullable to support e-commerce products
            $table->unsignedBigInteger('category_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productdetails', function (Blueprint $table) {
            // Revert category_id back to non-nullable
            $table->unsignedBigInteger('category_id')->nullable(false)->change();
        });
    }
};
