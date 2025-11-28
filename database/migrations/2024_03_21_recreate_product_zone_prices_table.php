<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop the table if it exists
        Schema::dropIfExists('product_zone_prices');

        // Create the table with the correct structure
        Schema::create('product_zone_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_detail_id')->constrained('productdetails')->onDelete('cascade');
            $table->foreignId('zone_id')->constrained()->onDelete('cascade');
            $table->decimal('selling_price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Add unique constraint to prevent duplicate zone prices for a product
            $table->unique(['product_detail_id', 'zone_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_zone_prices');
    }
}; 