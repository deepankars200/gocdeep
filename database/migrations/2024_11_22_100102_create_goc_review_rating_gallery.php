<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_review_rating_gallery', function (Blueprint $table) {
            $table->id('rimg_id'); // Primary key with auto increment
            $table->integer('rimg_r_id')->nullable(); // Reference to review ID (nullable)
            $table->string('rimg_image', 255)->nullable(); // Image path or URL (nullable)
            $table->string('rimg_date', 30)->nullable(); // Date when the image was uploaded (nullable)
            $table->string('rimg_time', 30)->nullable(); // Time when the image was uploaded (nullable)
            $table->string('rimg_ip', 30)->nullable(); // IP address from where the image was uploaded (nullable)
            $table->string('rimg_browser', 30)->nullable(); // Browser used during the upload (nullable)
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_review_rating_gallery');
    }
};
