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
            $table->boolean('is_featured_service')->default(false)->after('is_ecommerce');
            $table->boolean('is_featured_ecommerce')->default(false)->after('is_featured_service');
            $table->integer('featured_order')->nullable()->after('is_featured_ecommerce');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->dropColumn(['is_featured_service', 'is_featured_ecommerce', 'featured_order']);
        });
    }
};
