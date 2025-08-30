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
        Schema::create('z_resourcecategory_config', function (Blueprint $table) {
            $table->id('res_category_id');
            $table->string('res_category_name', 250)->nullable();
            $table->string('res_category_slug', 250)->nullable();
            $table->text('res_category_description')->nullable();
            $table->string('res_category_thumbnail', 110)->nullable();
            $table->string('res_thumbnail_alt_name', 30)->nullable();
            $table->string('res_image_source', 100)->nullable();
            $table->integer('res_category_parant_id')->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('Yes');
            $table->string('res_category_status', 250)->nullable();
            $table->string('res_category_publish_date', 50)->nullable();
            $table->string('res_category_page_title', 250)->nullable();
            $table->text('res_category_meta_keywords')->nullable();
            $table->text('res_category_meta_desc')->nullable();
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
        Schema::dropIfExists('z_resourcecategory_config');
    }
};
