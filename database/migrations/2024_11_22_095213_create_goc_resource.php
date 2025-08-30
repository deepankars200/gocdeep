<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_resource', function (Blueprint $table) {
            $table->id('res_id'); // Primary key
            $table->string('res_title', 255)->nullable(); // Title of the resource
            $table->string('res_slug', 255)->nullable(); // Slug for the resource
            $table->longText('res_description')->nullable(); // Description of the resource
            $table->string('res_thumbnail', 100)->nullable(); // Thumbnail image for the resource
            $table->string('image_type', 30)->nullable(); // Type of image file
            $table->string('res_alt_name', 50)->nullable(); // Alternative name for the image
            $table->string('res_img_source', 255)->nullable(); // Source of the image
            $table->integer('res_category_id')->default(0); // Category ID of the resource
            $table->string('file', 100)->nullable(); // File associated with the resource
            $table->string('file_type', 30)->nullable(); // Type of file (e.g., PDF, DOCX)
            $table->string('file_size', 30)->nullable(); // File size
            $table->string('res_file_name', 100)->nullable(); // File name of the resource
            $table->string('res_meta_title', 255)->nullable(); // Meta title for SEO
            $table->text('res_meta_keywords')->nullable(); // Meta keywords for SEO
            $table->longText('res_meta_description')->nullable(); // Meta description for SEO
            $table->string('res_status', 30)->nullable(); // Status of the resource
            $table->string('res_publish_dt', 50)->nullable(); // Publish date of the resource
            $table->integer('res_contributor')->nullable(); // Contributor ID (could reference a user or contributor)
            $table->string('date', 50)->nullable(); // Date of creation
            $table->string('time', 50)->nullable(); // Time of creation
            $table->string('res_update_date', 50)->nullable(); // Last update date
            $table->string('res_update_time', 50)->nullable(); // Last update time
            $table->string('ip', 50)->nullable(); // IP address of the user who created or updated the resource
            $table->string('browser', 50)->nullable(); // Browser details of the user
            $table->enum('res_visibility', ['Show', 'Hide'])->default('Show'); // Visibility status of the resource
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_resource');
    }
};

