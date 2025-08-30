<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_product_additional_information', function (Blueprint $table) {
            $table->id('addi_info_id'); // Primary key
            $table->integer('product_id')->nullable(); // Product ID (foreign key to goc_product)
            $table->string('addi_info_name', 100)->nullable(); // Additional information name
            $table->text('addi_info_description')->nullable(); // Additional information description
            $table->string('date', 30)->nullable(); // Date when the info was added
            $table->string('time', 30)->nullable(); // Time when the info was added
            $table->string('ip', 30)->nullable(); // IP address of the user
            $table->string('browser', 30)->nullable(); // Browser details of the user
        });
    }

    public function down()
    {
        Schema::dropIfExists('goc_product_additional_information');
    }
};
