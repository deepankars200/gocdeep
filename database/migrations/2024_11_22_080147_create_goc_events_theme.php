<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up(): void
    {
        Schema::create('goc_events_theme', function (Blueprint $table) {
            $table->id('theme_id'); // int(11) NOT NULL
            $table->string('theme_name', 255); // varchar(255) NOT NULL
            $table->string('theme_color_code', 255); // varchar(255) NOT NULL
            $table->string('theme_font_option', 255); // varchar(255) NOT NULL
            $table->enum('theme_display_type', ['light', 'dark'])->default('light'); // enum('light', 'dark') NOT NULL DEFAULT 'light'
            $table->string('theme_background_media', 255)->nullable(); // varchar(255) DEFAULT NULL

        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_events_theme');
    }
};
