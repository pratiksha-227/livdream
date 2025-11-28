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
        Schema::table('zones', function (Blueprint $table) {
            $table->dropColumn([
                'base_price_multiplier',
                'minimum_price',
                'maximum_price',
                'shipping_cost',
                'apply_tax',
                'tax_percentage'
            ]);
        });
    }
 
    public function down()
    {
        Schema::table('zones', function (Blueprint $table) {
            $table->decimal('base_price_multiplier', 8, 2)->default(1.00)->after('area');
            $table->decimal('minimum_price', 10, 2)->nullable()->after('base_price_multiplier');
            $table->decimal('maximum_price', 10, 2)->nullable()->after('minimum_price');
            $table->decimal('shipping_cost', 10, 2)->default(0.00)->after('maximum_price');
            $table->boolean('apply_tax')->default(true)->after('shipping_cost');
            $table->decimal('tax_percentage', 5, 2)->default(0.00)->after('apply_tax');
        });
    }
};
