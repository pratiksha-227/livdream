<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->json('adhesive_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('productdetails', function (Blueprint $table) {
            $table->bigInteger('adhesive_id')->nullable()->change();
        });
    }
};
