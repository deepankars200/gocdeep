<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_saved_card', function (Blueprint $table) {
            $table->id('card_id'); // Primary key with auto increment
            $table->bigInteger('u_id')->nullable(); // User ID associated with the saved card (nullable)
            $table->integer('role_id')->nullable(); // Role ID for the user (nullable)
            $table->integer('module_id')->nullable(); // Module ID associated with the saved card (nullable)
            $table->string('card_type', 30)->nullable(); // Type of the card (e.g., 'credit', 'debit') (nullable)
            $table->string('card_provider', 255)->nullable(); // Provider of the card (nullable)
            $table->string('card_no', 255)->nullable(); // Card number (nullable)
            $table->string('card_date', 30)->nullable(); // Card's expiration date (nullable)
            $table->string('card_time', 30)->nullable(); // Time the card was saved (nullable)
            $table->string('card_ip', 30)->nullable(); // IP address from which the card was saved (nullable)
            $table->string('card_browser', 30)->nullable(); // Browser used when the card was saved (nullable)
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_saved_card');
    }
};
