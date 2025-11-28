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
            $table->unsignedBigInteger('staff_client_entry_id')->nullable()->after('client_id');
            
            $table->foreign('staff_client_entry_id')
                  ->references('id')
                  ->on('staff_client_entries')
                  ->onDelete('set null');
            
            $table->index('staff_client_entry_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropForeign(['staff_client_entry_id']);
            $table->dropColumn('staff_client_entry_id');
        });
    }
};

