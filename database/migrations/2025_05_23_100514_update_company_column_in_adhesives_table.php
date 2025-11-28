<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCompanyColumnInAdhesivesTable extends Migration
{
    public function up()
    {
        Schema::table('adhesives', function (Blueprint $table) {
            // Drop the old string column if it exists
            if (Schema::hasColumn('adhesives', 'company')) {
                $table->dropColumn('company');
            }
    
            // ONLY add company_id if it doesn't exist
            if (!Schema::hasColumn('adhesives', 'company_id')) {
                $table->unsignedBigInteger('company_id')->after('name');
                $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            }
        });
    }
    

    public function down()
    {
        Schema::table('adhesives', function (Blueprint $table) {
            if (Schema::hasColumn('adhesives', 'company_id')) {
                $table->dropForeign(['company_id']);
                $table->dropColumn('company_id');
            }
    
            $table->string('company')->default('Default Company');
        });
    }
    
}
