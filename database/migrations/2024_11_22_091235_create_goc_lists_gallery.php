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
        Schema::create('goc_lists_gallery', function (Blueprint $table) {
            $table->id('gallery_id'); // Primary key
            $table->integer('list_id')->nullable(); // Foreign key referencing list
            $table->integer('gallery_sl_no')->nullable(); // Serial number
            $table->string('gallery_image', 255)->nullable(); // Image file name
            $table->string('gallery_alt_name', 255)->nullable(); // Alt text for the image
            $table->longText('gallery_img_desc')->nullable(); // Description of the image
            $table->string('gallery_ext', 50)->nullable(); // Image extension
            $table->string('gallery_source', 255)->nullable(); // Source of the image
            $table->string('date', 50)->nullable(); // Creation date
            $table->string('time', 50)->nullable(); // Creation time
            $table->string('ip', 50)->nullable(); // IP address
            $table->string('browser', 50)->nullable(); // Browser
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_lists_gallery');
    }
};
