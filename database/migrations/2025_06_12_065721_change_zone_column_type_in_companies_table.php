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
        Schema::table('companies', function (Blueprint $table) {
            // Change column type to unsignedBigInteger
            $table->unsignedBigInteger('zone')->nullable()->change();

            // Step 2: Add foreign key constraint
            $table->foreign('zone')->references('id')->on('zones')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        Schema::table('companies', function (Blueprint $table) {
        // Drop foreign key
        $table->dropForeign(['zone']);

        // Revert column to string (or whatever it was originally)
        $table->string('zone')->change();
    });
    }
};
