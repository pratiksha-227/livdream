<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            if (!Schema::hasColumn('quotations', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('user_id')->constrained('users');
            }
            if (!Schema::hasColumn('quotations', 'client_user_id')) {
                $table->foreignId('client_user_id')->nullable()->after('client_id')->constrained('users');
            }
            if (!Schema::hasColumn('quotations', 'address_id')) {
                $table->foreignId('address_id')->nullable()->after('client_user_id')->constrained('user_addresses');
            }
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            if (Schema::hasColumn('quotations', 'address_id')) {
                $table->dropConstrainedForeignId('address_id');
            }
            if (Schema::hasColumn('quotations', 'client_user_id')) {
                $table->dropConstrainedForeignId('client_user_id');
            }
            if (Schema::hasColumn('quotations', 'created_by')) {
                $table->dropConstrainedForeignId('created_by');
            }
        });
    }
};


