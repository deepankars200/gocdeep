<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_review_rating', function (Blueprint $table) {
            $table->id('r_id'); // Primary key with auto increment
            $table->integer('u_id')->nullable(); // User ID (nullable)
            $table->integer('role_id')->nullable(); // Role ID (nullable)
            $table->integer('module_id')->nullable(); // Module ID (nullable)
            $table->integer('prod_id')->nullable(); // Product ID (nullable)
            $table->longText('r_title')->nullable(); // Review title (nullable)
            $table->longText('r_msg')->nullable(); // Review message (nullable)
            $table->string('r_rating', 100)->nullable(); // Rating (nullable)
            $table->string('r_date', 30)->nullable(); // Date of the review (nullable)
            $table->string('r_time', 30)->nullable(); // Time of the review (nullable)
            $table->string('r_ip', 30)->nullable(); // IP address (nullable)
            $table->string('r_browser', 30)->nullable(); // Browser details (nullable)
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_review_rating');
    }
};
