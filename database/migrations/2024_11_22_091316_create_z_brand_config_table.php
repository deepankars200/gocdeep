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
        Schema::create('z_brand_config', function (Blueprint $table) {
            $table->id('brand_id'); 
            $table->string('brand_name', 250)->nullable();
            $table->string('brand_website', 255)->nullable();
            $table->string('brand_slug', 250)->nullable();
            $table->text('brand_description')->nullable();
            $table->string('brand_thumbnail', 110)->nullable();
            $table->integer('brand_parant_id')->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('Yes');
            $table->string('brand_status', 250)->nullable();
            $table->string('brand_publish_date', 50)->nullable();
            $table->string('brand_page_title', 250)->nullable();
            $table->text('brand_meta_keywords')->nullable();
            $table->text('brand_meta_desc')->nullable();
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
        Schema::dropIfExists('z_brand_config');
    }
};
