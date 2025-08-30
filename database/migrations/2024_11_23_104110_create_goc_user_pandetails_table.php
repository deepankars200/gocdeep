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
        Schema::create('goc_user_pandetails', function (Blueprint $table) {
            $table->id('pan_id'); // Primary key, auto-incrementing
            $table->bigInteger('u_id')->nullable(); // User ID
            $table->integer('role_id')->nullable(); // Role ID
            $table->integer('module_id')->nullable(); // Module ID
            $table->string('pan_card_number', 255)->nullable(); // PAN card number
            $table->text('pan_full_name')->nullable(); // Full name on PAN card
            $table->string('pan_image', 255)->nullable(); // PAN card image path
            $table->string('pan_date', 30)->nullable(); // Date of record
            $table->string('pan_time', 30)->nullable(); // Time of record
            $table->string('pan_ip', 30)->nullable(); // IP address
            $table->string('pan_browser', 30)->nullable(); // Browser information
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_user_pandetails');
    }
};
