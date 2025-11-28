<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staff_client_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id'); // admin or employee ID
            $table->string('staff_type', 50); // 'admin' or 'employee'
            $table->string('name', 255);
            $table->string('phone', 20);
            $table->string('whatsapp_number', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->text('address');
            $table->string('city', 100);
            $table->string('zip', 20);
            $table->string('company_name', 255)->nullable();
            $table->string('gst_number', 30)->nullable();
            $table->timestamps();

            // Foreign key to users table
            $table->foreign('staff_id')->references('id')->on('users')->onDelete('cascade');
            
            // Indexes for faster lookups
            $table->index('staff_id');
            $table->index('phone');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_client_entries');
    }
};

