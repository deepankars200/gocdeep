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
        Schema::create('goc_lists', function (Blueprint $table) {
            $table->id('list_id'); // Primary key
            $table->string('list_title', 255)->nullable(); // List title
            $table->string('list_slug', 255)->nullable(); // Slug
            $table->string('list_page_title', 255)->nullable(); // Page title
            $table->string('list_meta_keywords', 255)->nullable(); // Meta keywords
            $table->string('list_meta_description', 255)->nullable(); // Meta description
            $table->string('list_status', 50)->nullable(); // Status
            $table->integer('list_author_id')->nullable(); // Author ID
            $table->string('list_publish_dt', 50)->nullable(); // Publish date
            $table->string('list_create_date', 50)->nullable(); // Creation date
            $table->string('list_create_time', 50)->nullable(); // Creation time
            $table->string('list_update_date', 50)->nullable(); // Update date
            $table->string('list_update_time', 50)->nullable(); // Update time
            $table->string('ip', 50)->nullable(); // IP address
            $table->string('browser', 50)->nullable(); // Browser
            $table->enum('list_visibility', ['Show', 'Hide'])->default('Show'); // Visibility
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_lists');
    }
};
