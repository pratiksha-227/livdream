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
        Schema::table('productdetails', function (Blueprint $table) {
            $table->string('purchase_code')->nullable()->before('purchase_cost');
            $table->string('selling_code')->nullable()->after('purchase_cost');
            $table->string('display_code')->nullable()->after('selling_price');
            $table->decimal('display_cost', 12, 2)->nullable()->after('display_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->dropColumn(['purchase_code', 'selling_code', 'display_code', 'display_cost']);
        });
    }
};
