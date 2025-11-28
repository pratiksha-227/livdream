<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('productdetail_id'); // Foreign key to productdetails
            $table->string('variation_type'); // e.g., color, size, etc.
            $table->string('variation_value'); // e.g., Red, Large, etc.
            $table->string('image_path')->nullable(); // Optional: image for the variation
            $table->timestamps();

            $table->foreign('productdetail_id')->references('id')->on('productdetails')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
