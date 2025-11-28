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
            if (Schema::hasColumn('productdetails', 'application_area')) {
                $table->dropColumn('application_area');
            }
            if (Schema::hasColumn('productdetails', 'labor_charges')) {
                $table->dropColumn('labor_charges');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->string('application_area')->nullable();
            $table->decimal('labor_charges', 10, 2)->nullable();
        });
    }
}; 