<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->string('gst');
            $table->string('city');
            $table->string('pincode');
            $table->string('type'); // Manufacturer, Distributor, etc.
            $table->string('relation'); // Customer, Supplier, Both
            $table->string('product_category'); // Adhesives, etc.
            $table->string('zone'); // North, South, etc.

            // Sales Executive
            $table->string('sales_executive_name')->nullable();
            $table->string('sales_executive_phone')->nullable();
            $table->string('sales_executive_email')->nullable();

            // Channel Partner
            $table->string('channel_partner_name')->nullable();
            $table->string('channel_partner_phone')->nullable();
            $table->string('channel_partner_email')->nullable();

            // Sales Representative
            $table->string('sales_rep_name')->nullable();
            $table->string('sales_rep_phone')->nullable();
            $table->string('sales_rep_email')->nullable();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
