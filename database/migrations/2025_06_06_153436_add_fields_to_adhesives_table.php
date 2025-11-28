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
        Schema::table('adhesives', function (Blueprint $table) {
           
           
            $table->string('average')->nullable()->after('purchase_cost');
    
            $table->string('adhesive_image')->nullable()->after('average'); // must come before using it in ->after()
            $table->string('warranty_unit')->nullable()->after('adhesive_image');
            $table->integer('warranty_value')->nullable()->after('warranty_unit');

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('adhesives', function (Blueprint $table) {
         
            $table->dropColumn([
               
               
                'average',
               
                'warranty_unit',
                'warranty_value',
            ]);
        });
        
    }
};
