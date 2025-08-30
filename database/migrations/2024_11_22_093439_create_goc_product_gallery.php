<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_product_gallery', function (Blueprint $table) {
            $table->id('gallery_id'); // Primary key
            $table->integer('product_id')->nullable(); // Foreign key to goc_product
            $table->string('image_name', 100)->nullable(); // Image name
            $table->text('image_type')->nullable(); // Image type (e.g., jpeg, png)
            $table->string('date', 30)->nullable(); // Date the image was added
            $table->string('time', 30)->nullable(); // Time the image was added
            $table->string('ip', 30)->nullable(); // IP address of the user
            $table->string('browser', 30)->nullable(); // Browser details of the user
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_product_gallery');
    }
};
