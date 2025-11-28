<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->json('other_parameters')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->text('other_parameters')->nullable()->change();
        });
    }
};