<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->json('application_area')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->string('application_area')->nullable()->change();
        });
    }
};
