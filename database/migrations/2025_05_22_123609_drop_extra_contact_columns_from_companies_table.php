<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropExtraContactColumnsFromCompaniesTable extends Migration
{
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
              
                'channel_partner_name',
                'channel_partner_phone',
                'channel_partner_email',
                'sales_rep_name',
                'sales_rep_phone',
                'sales_rep_email',
            ]);
        });
    }

    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
         
            $table->string('channel_partner_name')->nullable();
            $table->string('channel_partner_phone')->nullable();
            $table->string('channel_partner_email')->nullable();
            $table->string('sales_rep_name')->nullable();
            $table->string('sales_rep_phone')->nullable();
            $table->string('sales_rep_email')->nullable();
        });
    }
}
