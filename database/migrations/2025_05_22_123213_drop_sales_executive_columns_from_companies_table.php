<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropSalesExecutiveColumnsFromCompaniesTable extends Migration
{
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'sales_executive_name',
                'sales_executive_phone',
                'sales_executive_email'
            ]);
        });
    }

    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('sales_executive_name')->nullable();
            $table->string('sales_executive_phone')->nullable();
            $table->string('sales_executive_email')->nullable();
        });
    }
}
