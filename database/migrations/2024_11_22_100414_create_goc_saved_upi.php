<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up():void
    {
        Schema::create('goc_saved_upi', function (Blueprint $table) {
            $table->id('upi_id'); // Primary key with auto increment
            $table->bigInteger('u_id')->nullable(); // User ID associated with the saved UPI (nullable)
            $table->integer('role_id')->nullable(); // Role ID for the user (nullable)
            $table->integer('module_id')->nullable(); // Module ID associated with the saved UPI (nullable)
            $table->string('upi_provider', 255)->nullable(); // UPI provider name (nullable)
            $table->longText('upi_payUpi_id')->nullable(); // UPI ID for payment (nullable)
            $table->string('upi_date', 30)->nullable(); // Date when the UPI was saved (nullable)
            $table->string('upi_time', 30)->nullable(); // Time when the UPI was saved (nullable)
            $table->string('upi_ip', 30)->nullable(); // IP address from which the UPI was saved (nullable)
            $table->string('upi_browser', 30)->nullable(); // Browser used when the UPI was saved (nullable)
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_saved_upi');
    }
};
