<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop old string column (if it exists)
            if (Schema::hasColumn('users', 'usertype')) {
                $table->dropColumn('usertype');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            // Add new integer column
            $table->tinyInteger('usertype')->default(2)->after('email'); // 1 = Admin, 2 = Employee
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('usertype');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('usertype')->default('admin');
        });
    }
};
