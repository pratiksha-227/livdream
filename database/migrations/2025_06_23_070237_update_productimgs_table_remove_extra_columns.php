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
            $table->dropColumn([
                'pdf_name',
                'product_color',
                'product_code',
                'purchase_cost',
                'selling_price',
                'discount_price',
                'stock_available',
                'low_stock',
                'back_order',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productimgs', function (Blueprint $table) {
            //
        });
    }
};
