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
        Schema::table('payments', function (Blueprint $table) {
            // Add total_amount column before amount column
            $table->decimal('total_amount', 10, 2)->after('quotation_id');
            
            // Add remaining_amount column after amount column
            $table->decimal('remaining_amount', 10, 2)->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['total_amount', 'remaining_amount']);
        });
    }
};