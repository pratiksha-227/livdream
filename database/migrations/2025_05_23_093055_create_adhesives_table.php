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
        Schema::create('adhesives', function (Blueprint $table) {
            $table->id();
            $table->string('company')->default('Default Company')->change();
            $table->string('name');
            $table->string('quantity');
            
            $table->string('purchase_cost');
            $table->string('selling_price');
            
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adhesives');
    }
};
