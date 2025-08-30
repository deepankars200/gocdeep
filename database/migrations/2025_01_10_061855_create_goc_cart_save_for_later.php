<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('goc_cart_save_for_later', function (Blueprint $table) {
            $table->id('csfl_id'); // `bigint(11) NOT NULL`
            $table->integer('user_id')->nullable(false); // `int(11) NOT NULL`
            $table->integer('role_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('module_id')->nullable(); // `int(11) DEFAULT NULL
            $table->integer('item_id')->nullable(false); // `int(11) NOT NULL`
            $table->string('item_type')->nullable();
            $table->integer('quantity')->nullable(false); // `int(11) NOT NULL`
            $table->string('date', 30)->nullable(false); // `varchar(30) NOT NULL`
            $table->string('time', 30)->nullable(false); // `varchar(30) NOT NULL`
            $table->string('ip', 30)->nullable(false); // `varchar(30) NOT NULL`
            $table->string('browser', 30)->nullable(false); // `varchar(30) NOT NULL`
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_cart_save_for_later');
    }
};
