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
        Schema::table('product_variations', function (Blueprint $table) {
            $table->decimal('variation_price', 10, 2)->nullable()->after('image_path');
            $table->json('zone_prices')->nullable()->after('variation_price');
        });
    }
    
    public function down()
    {
        Schema::table('product_variations', function (Blueprint $table) {
            $table->dropColumn(['variation_price', 'zone_prices']);
        });
    }
    
};
