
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
        Schema::create('product_sample_imgs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_detail_id');
            $table->unsignedBigInteger('product_img_id')->nullable(); // Assuming product_img_id can be null if sample is not tied to a specific product image
            $table->string('image_path');
            $table->timestamps();

            $table->foreign('product_detail_id')->references('id')->on('productdetails')->onDelete('cascade');
            // Assuming product_img_id references the productimgs table
            $table->foreign('product_img_id')->references('id')->on('productimgs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_sample_imgs');
    }
};
