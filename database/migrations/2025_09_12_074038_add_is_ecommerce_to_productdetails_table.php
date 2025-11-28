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
        Schema::table('productdetails', function (Blueprint $table) {
            $table->boolean('is_ecommerce')->default(0)->after('product_description');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productdetails', function (Blueprint $table) {
            //
        });
    }
};
