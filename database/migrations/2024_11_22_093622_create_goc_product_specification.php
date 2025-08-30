<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_product_specification', function (Blueprint $table) {
            $table->id('specification_id'); // Primary key
            $table->integer('product_id')->nullable(); // Foreign key to goc_product
            $table->string('specification_name', 100)->nullable(); // Name of the specification
            $table->text('specification_description')->nullable(); // Description of the specification
            $table->string('date', 30)->nullable(); // Date the specification was added
            $table->string('time', 30)->nullable(); // Time the specification was added
            $table->string('ip', 30)->nullable(); // IP address of the user
            $table->string('browser', 30)->nullable(); // Browser details of the user
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_product_specification');
    }
};
