<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveDeletedAtFromAllTables extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('companies', 'deleted_at')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('deleted_at');
            });
        }

        if (Schema::hasColumn('contacts', 'deleted_at')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->dropColumn('deleted_at');
            });
        }

        if (Schema::hasColumn('godowns', 'deleted_at')) {
            Schema::table('godowns', function (Blueprint $table) {
                $table->dropColumn('deleted_at');
            });
        }
    }

    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('godowns', function (Blueprint $table) {
            $table->softDeletes();
        });
    }


};
