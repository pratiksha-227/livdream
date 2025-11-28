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
        Schema::table('users', function (Blueprint $table) {
            // Drop the existing 'usertype' column if it's a string
            if (Schema::hasColumn('users', 'usertype')) {
                $table->dropColumn('usertype');
            }

            // Then add a new tinyInteger 'usertype' column
            $table->tinyInteger('usertype')->default(2)->after('email'); // 1 = admin, 2 = employee
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('usertype');
        });
    }
};
   