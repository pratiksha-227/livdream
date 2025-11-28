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
            // Drop the old 'relation' column if it exists
            if (Schema::hasColumn('companies', 'relation')) {
                $table->dropColumn('relation');
            }

            // Add new foreign key relation_id
            if (!Schema::hasColumn('companies', 'relation_id')) {
                $table->unsignedBigInteger('relation_id')->nullable()->after('type');
            }

            $table->foreign('relation_id')
                  ->references('id')
                  ->on('relations')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['relation_id']);
            $table->dropColumn('relation_id');

            // Optionally restore old column
            $table->string('relation')->nullable();
        });
    }
};
