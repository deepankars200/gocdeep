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
        Schema::create('goc_gloassary', function (Blueprint $table) {
            $table->id('gloassary_id');
            $table->string('gloassary_f_letter', 30)->nullable();
            $table->string('gloassary_title', 255)->nullable();
            $table->longText('gloassary_desc')->nullable();
            $table->integer('gloassary_author_id')->nullable();
            $table->string('create_date', 50)->nullable(false);
            $table->string('create_time', 50)->nullable(false);
            $table->string('update_date', 50)->nullable(false);
            $table->string('update_time', 50)->nullable(false);
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_gloassary');
    }
};
