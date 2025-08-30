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
        Schema::create('goc_info_graphics', function (Blueprint $table) {
            $table->id('info_id'); // Primary key
            $table->string('info_thumbnail', 100)->nullable(); // Thumbnail image path
            $table->string('thumbnail_alt_name', 30)->nullable(); // Thumbnail alt name
            $table->string('image_source', 100)->nullable(); // Image source path
            $table->longText('info_description')->nullable(); // Description
            $table->string('info_page_title', 255)->nullable(); // Page title
            $table->text('info_meta_keywords')->nullable(); // Meta keywords
            $table->longText('info_meta_description')->nullable(); // Meta description
            $table->string('info_status', 30)->nullable(); // Status
            $table->string('info_publish_dt', 50)->nullable(); // Publish date and time
            $table->string('date', 30)->nullable(); // Date
            $table->string('time', 30)->nullable(); // Time
            $table->string('info_update_date', 30)->nullable(); // Last update date
            $table->string('info_update_time', 30)->nullable(); // Last update time
            $table->unsignedInteger('author_id')->nullable(); // Author ID
            $table->string('ip', 30)->nullable(); // IP address
            $table->string('browser', 30)->nullable(); // Browser
            $table->enum('info_visibility', ['Show', 'Hide'])->default('Show'); // Visibility status
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_info_graphics');
    }
};
