<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_product_style', function (Blueprint $table) {
            $table->id('style_id'); // Primary key
            $table->integer('product_id')->nullable(); // Foreign key to goc_product
            $table->string('style_name', 255)->nullable(); // Name of the style
            $table->string('style_images', 255)->nullable(); // Path to style images
            $table->string('date', 30)->nullable(); // Date the style was added
            $table->string('time', 30)->nullable(); // Time the style was added
            $table->string('ip', 30)->nullable(); // IP address of the user
            $table->string('browser', 30)->nullable(); // Browser details of the user
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_product_style');
    }
};
