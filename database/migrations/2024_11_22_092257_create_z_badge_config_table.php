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
        Schema::create('z_badge_config', function (Blueprint $table) {
            $table->id('badge_id'); // Auto-increment primary key for badge_id
            $table->string('badge_name', 250)->nullable();
            $table->text('badge_description')->nullable();
            $table->string('badge_thumbnail', 110)->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('Yes');
            $table->string('badge_status', 250)->nullable();
            $table->string('badge_publish_date', 50)->nullable();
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
        Schema::dropIfExists('z_badge_config');
    }
};
