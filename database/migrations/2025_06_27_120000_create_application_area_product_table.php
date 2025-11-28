<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('application_area_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('productdetails')->onDelete('cascade');
            $table->foreignId('application_area_id')->constrained('application_areas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('application_area_product');
    }
}; 