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
        Schema::create('productdetails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('category_id');
            $table->string('name');
            $table->float('length')->nullable();
            $table->float('width')->nullable();
            $table->float('thickness')->nullable();
            $table->string('unit')->nullable();
            $table->json('add_size')->nullable();
            $table->unsignedBigInteger('adhesive_id')->nullable();
            $table->integer('delivery_duration')->nullable();
            $table->string('delivery_unit')->nullable();
            $table->decimal('gst_percentage', 10, 2)->nullable();
            $table->integer('warranty_period')->nullable();
            $table->string('warranty_type')->nullable();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('adhesive_id')->references('id')->on('adhesives')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productdetails');
    }
};
