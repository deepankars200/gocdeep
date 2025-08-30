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
        Schema::create('z_interest_config', function (Blueprint $table) {
            $table->id('interest_id');
            $table->string('interest_name', 250)->nullable();
            $table->string('interest_slug', 250)->nullable();
            $table->text('interest_desc')->nullable();
            $table->string('interest_thumbnail', 110)->nullable();
            $table->string('thumbnail_alt_name', 30)->nullable();
            $table->string('image_source', 100)->nullable();
            $table->integer('interest_parent_id')->nullable();
            $table->enum('interest_is_visible', ['Yes', 'No'])->default('Yes');
            $table->string('interest_status', 250)->nullable();
            $table->string('interest_publish_date', 50)->nullable();
            $table->string('interest_page_title', 250)->nullable();
            $table->text('interest_meta_keywords')->nullable();
            $table->text('interest_meta_desc')->nullable();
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
        Schema::dropIfExists('z_interest_config');
    }
};
