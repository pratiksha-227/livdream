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
        Schema::table('adhesives', function (Blueprint $table) {
            $table->integer('purchase_cost')->nullable()->change();
            $table->integer('selling_price')->nullable()->change();
            // Or if you want default 0 instead of null:
            // $table->integer('purchase_cost')->default(0)->change();
            // $table->integer('selling_price')->default(0)->change();
        });
    }
    
    public function down()
    {
        Schema::table('adhesives', function (Blueprint $table) {
            $table->integer('purchase_cost')->default(0)->change();
            $table->integer('selling_price')->default(0)->change();
        });
    }
    
};
