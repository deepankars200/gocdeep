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
        Schema::create('goc_cart', function (Blueprint $table) {
            $table->id('cart_id'); // `bigint(11) NOT NULL`
            $table->integer('user_id')->nullable(false); // `int(11) NOT NULL`
            $table->integer('product_id')->nullable(false); // `int(11) NOT NULL`
            $table->integer('quantity')->nullable(false); // `int(11) NOT NULL`
            $table->string('price', 10)->nullable(false); // `varchar(10) NOT NULL`
            $table->string('date', 30)->nullable(false); // `varchar(30) NOT NULL`
            $table->string('time', 30)->nullable(false); // `varchar(30) NOT NULL`
            $table->string('ip', 30)->nullable(false); // `varchar(30) NOT NULL`
            $table->string('browser', 30)->nullable(false); // `varchar(30) NOT NULL`

        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_cart');
    }
};
