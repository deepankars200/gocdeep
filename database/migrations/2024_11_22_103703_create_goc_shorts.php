<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_shorts', function (Blueprint $table) {
            $table->id('shorts_id'); // Primary key with auto increment
            $table->string('shorts_thumbnail', 100)->nullable(); // Thumbnail for the short (nullable)
            $table->string('thumbnail_alt_name', 30)->nullable(); // Alt name for the thumbnail (nullable)
            $table->string('image_source', 100)->nullable(); // Source URL of the image (nullable)
            $table->longText('shorts_description')->nullable(); // Description for the short (nullable)
            $table->string('shorts_page_title', 255)->nullable(); // Page title for the short (nullable)
            $table->text('shorts_meta_keywords')->nullable(); // Meta keywords for the short (nullable)
            $table->longText('shorts_meta_description')->nullable(); // Meta description for the short (nullable)
            $table->string('shorts_status', 30)->nullable(); // Status of the short (nullable)
            $table->string('shorts_publish_dt', 50)->nullable(); // Publish date of the short (nullable)
            $table->string('date', 30)->nullable(); // Date of creation (nullable)
            $table->string('time', 30)->nullable(); // Time of creation (nullable)
            $table->string('shorts_update_date', 30)->nullable(); // Date of last update (nullable)
            $table->string('shorts_update_time', 30)->nullable(); // Time of last update (nullable)
            $table->integer('author_id')->nullable(); // Author ID associated with the short (nullable)
            $table->string('ip', 30)->nullable(); // IP address where the short was created (nullable)
            $table->string('browser', 30)->nullable(); // Browser used when the short was created (nullable)
            $table->enum('shots_visibility', ['Show', 'Hide'])->default('Show'); // Visibility status (Show or Hide)
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_shorts');
    }
};

