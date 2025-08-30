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
        Schema::create('z_size_config', function (Blueprint $table) {
            $table->id('size_id');
            $table->string('size_name')->nullable();
            $table->longText('size_code')->nullable();
            $table->string('size_chart')->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('No');
            $table->string('size_status', 30)->nullable();
            $table->string('size_publish_date', 50)->nullable();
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
        Schema::dropIfExists('z_size_config');
    }
};
