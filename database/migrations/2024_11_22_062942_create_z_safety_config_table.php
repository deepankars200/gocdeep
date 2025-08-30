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
        Schema::create('z_safety_config', function (Blueprint $table) {
            $table->id('safety_id');
            $table->string('safety_name', 255)->nullable();
            $table->longText('safety_description')->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('No');
            $table->string('safety_status', 30)->nullable();
            $table->string('safety_publish_date', 50)->nullable();
            $table->string('date', 30)->nullable();
            $table->string('time', 30)->nullable();
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('z_safety_config');
    }
};
