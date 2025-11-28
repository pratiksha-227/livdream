<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('product_zone_prices', function (Blueprint $table) {
            // Drop existing foreign key constraints if they exist
            if (Schema::hasColumn('product_zone_prices', 'product_id')) {
                $table->dropForeign(['product_id']);
                $table->dropColumn('product_id');
            }

            // Add new column if it doesn't exist
            if (!Schema::hasColumn('product_zone_prices', 'product_detail_id')) {
                $table->foreignId('product_detail_id')->after('id')->constrained('productdetails')->onDelete('cascade');
            }

            // Update unique constraint
            $table->dropUnique(['product_id', 'zone_id']);
            $table->unique(['product_detail_id', 'zone_id']);
        });
    }

    public function down()
    {
        Schema::table('product_zone_prices', function (Blueprint $table) {
            // Drop new foreign key and column
            $table->dropForeign(['product_detail_id']);
            $table->dropColumn('product_detail_id');

            // Restore original column and constraint
            $table->foreignId('product_id')->after('id')->constrained('products')->onDelete('cascade');
            $table->unique(['product_id', 'zone_id']);
        });
    }
}; 