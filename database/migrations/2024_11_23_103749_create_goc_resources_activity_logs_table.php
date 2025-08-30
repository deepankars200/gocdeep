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
        Schema::create('goc_resources_activity_logs', function (Blueprint $table) {
            $table->id('resources_activity_log_id'); // Primary key, auto-incrementing
            $table->integer('u_id')->nullable(); // User ID
            $table->integer('role_id')->nullable(); // Role ID
            $table->integer('module_id')->nullable(); // Module ID
            $table->string('user_name', 255)->nullable(); // User name
            $table->string('activity_type', 255)->nullable(); // Type of activity
            $table->text('activity_notes')->nullable(); // Notes about the activity
            $table->integer('id')->nullable(); // Additional ID
            $table->string('date', 255)->nullable(); // Activity date
            $table->string('time', 255)->nullable(); // Activity time
            $table->string('ip', 255)->nullable(); // IP address
            $table->string('browser', 255)->nullable(); // Browser used
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_resources_activity_logs');
    }
};
