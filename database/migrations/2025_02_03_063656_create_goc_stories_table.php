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
        Schema::create('goc_stories', function (Blueprint $table) {
            $table->id('stories_id');
            $table->bigInteger('u_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->string('story_title', 255)->nullable();
            $table->string('story_slug', 255)->nullable();
            $table->longText('story_description')->nullable();
            $table->string('story_thumbnail', 100)->nullable();
            $table->text('image_type')->nullable();
            $table->enum('story_publish', ['Yes', 'No'])->default('No');
            $table->enum('story_review', ['Pending', 'Approve', 'Rejected'])->default('Pending');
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
        Schema::dropIfExists('goc_stories');
    }
};
