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
        Schema::create('z_blogcategory_config', function (Blueprint $table) {
            $table->id('category_id');
            $table->string('category_name', 250)->nullable();
            $table->string('category_slug', 250)->nullable();
            $table->text('category_description')->nullable();
            $table->string('category_thumbnail', 110)->nullable();
            $table->string('thumbnail_alt_name', 30)->nullable();
            $table->string('image_source', 100)->nullable();
            $table->integer('category_parant_id')->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('Yes');
            $table->string('category_status', 250)->nullable();
            $table->string('category_publish_date', 50)->nullable();
            $table->string('category_page_title', 250)->nullable();
            $table->text('category_meta_keywords')->nullable();
            $table->text('category_meta_desc')->nullable();
            $table->string('date', 30)->nullable();
            $table->string('time', 30)->nullable();
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('z_blogcategory_config');
    }
};
