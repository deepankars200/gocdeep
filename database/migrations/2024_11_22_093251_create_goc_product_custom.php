<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_product_custom', function (Blueprint $table) {
            $table->id('custom_id'); // Primary key
            $table->integer('product_id')->nullable(); // Product ID (foreign key to goc_product)
            $table->string('custom_attribute', 255)->nullable(); // Custom attribute name
            $table->string('custom_value', 255)->nullable(); // Custom attribute value
            $table->string('date', 30)->nullable(); // Date when custom attribute was added
            $table->string('time', 30)->nullable(); // Time when custom attribute was added
            $table->string('ip', 30)->nullable(); // IP address of the user
            $table->string('browser', 30)->nullable(); // Browser details of the user
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_product_custom');
    }
};
