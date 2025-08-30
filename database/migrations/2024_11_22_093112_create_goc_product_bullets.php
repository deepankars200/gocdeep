<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_product_bullets', function (Blueprint $table) {
            $table->id('bullet_id'); // Primary key
            $table->integer('product_id')->nullable(); // Product ID (foreign key to goc_product)
            $table->text('bullet_point')->nullable(); // Bullet point description
            $table->string('date', 30)->nullable(); // Date when the bullet point was added
            $table->string('time', 30)->nullable(); // Time when the bullet point was added
            $table->string('ip', 30)->nullable(); // IP address of the user
            $table->string('browser', 30)->nullable(); // Browser details of the user
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_product_bullets');
    }
};
