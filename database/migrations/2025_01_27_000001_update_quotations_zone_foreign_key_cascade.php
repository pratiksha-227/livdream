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
        Schema::table('quotations', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['zone_id']);
            
            // Recreate it with CASCADE DELETE
            $table->foreign('zone_id')->references('id')->on('zones')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            // Drop the cascade foreign key
            $table->dropForeign(['zone_id']);
            
            // Recreate the original constraint
            $table->foreign('zone_id')->references('id')->on('zones');
        });
    }
};
