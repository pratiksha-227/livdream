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
        Schema::table('sample', function (Blueprint $table) {
            $table->string('sample_color')->nullable()->after('sample_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sample', function (Blueprint $table) {
            $table->dropColumn('sample_color');
        });
    }
};
