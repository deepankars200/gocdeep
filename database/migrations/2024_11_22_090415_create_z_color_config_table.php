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
        Schema::create('z_color_config', function (Blueprint $table) {
            $table->id('color_id');
            $table->string('color_name', 255)->nullable();
            $table->longText('color_code')->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('No');
            $table->string('color_status', 30)->nullable();
            $table->string('color_publish_date', 50)->nullable();
            $table->string('date', 30)->nullable();
            $table->string('time', 30)->nullable();
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('z_color_config');
    }
};
