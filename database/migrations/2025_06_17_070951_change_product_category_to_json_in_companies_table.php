<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, convert existing string data to JSON format
        DB::table('companies')
            ->whereNotNull('product_category')
            ->orderBy('id')
            ->each(function ($company) {
                $categories = $company->product_category;
                if ($categories) {
                    // Convert comma-separated string to JSON array
                    $categoryArray = array_filter(explode(',', $categories));
                    $jsonCategories = json_encode($categoryArray);
                    
                    DB::table('companies')
                        ->where('id', $company->id)
                        ->update(['product_category' => $jsonCategories]);
                }
            });

        // Then change the column type
        Schema::table('companies', function (Blueprint $table) {
            $table->json('product_category')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // First convert JSON back to string
        DB::table('companies')
            ->whereNotNull('product_category')
            ->orderBy('id')
            ->each(function ($company) {
                $categories = json_decode($company->product_category, true);
                if ($categories) {
                    $stringCategories = implode(',', $categories);
                    
                    DB::table('companies')
                        ->where('id', $company->id)
                        ->update(['product_category' => $stringCategories]);
                }
            });

        // Then change the column type back
        Schema::table('companies', function (Blueprint $table) {
            $table->string('product_category')->nullable()->change();
        });
    }
};
