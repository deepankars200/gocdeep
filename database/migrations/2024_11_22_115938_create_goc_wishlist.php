<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up():void
    {
        Schema::create('goc_wishlist', function (Blueprint $table) {
            $table->id('id'); // Auto-incrementing primary key
            $table->unsignedBigInteger('user_id'); // Foreign key for user
            $table->unsignedBigInteger('product_id'); // Foreign key for product
            $table->string('date', 30); // Date of wishlist addition
            $table->string('time', 30); // Time of wishlist addition
            $table->string('ip', 30); // IP address of the user
            $table->string('browser', 30); // Browser used by the user
        });
    }


    public function down():void
    {
        Schema::dropIfExists('goc_wishlist');
    }
};
