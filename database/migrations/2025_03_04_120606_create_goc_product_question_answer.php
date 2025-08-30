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
        Schema::create('goc_product_question_answer', function (Blueprint $table) {
            $table->id('ans_id');
            $table->integer('u_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->integer('prod_id')->nullable();
            $table->integer('q_id')->nullable();
            $table->longText('ans_msg')->nullable();
            $table->string('create_date', 30);
            $table->string('create_time', 30);
            $table->string('update_date', 30);
            $table->string('update_time', 30);
            $table->string('ip', 30);
            $table->string('browser', 30);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_product_question_answer');
    }
};
