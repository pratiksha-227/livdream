<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productimgs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_detail_id')->constrained('productdetails')->onDelete('cascade');
            $table->string('image_path')->nullable();
            $table->string('pdf_name');
            $table->string('product_code')->nullable();
            $table->string('product_color')->nullable();
            $table->decimal('purchase_cost', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->boolean('stock_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productimgs');
    }
};