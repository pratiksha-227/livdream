<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // ... existing code ...
   public function up()
   {
       Schema::table('productdetails', function (Blueprint $table) {
           $table->string('pdf_name')->nullable()->after('name');
           $table->string('product_code')->nullable()->after('pdf_name');
           $table->string('application_area')->nullable()->after('product_code');
           $table->decimal('purchase_cost', 10, 2)->nullable()->after('warranty_type');
           $table->decimal('selling_price', 10, 2)->nullable()->after('purchase_cost');
           $table->decimal('discount_price', 10, 2)->nullable()->after('selling_price');
           $table->boolean('stock_available')->default(true)->after('discount_price');
           $table->boolean('out_of_stock')->default(false)->after('stock_available');
           $table->boolean('back_order')->default(false)->after('out_of_stock');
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
