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
        Schema::create('goc_breaking_news', function (Blueprint $table) {
            $table->id('news_id');
            $table->string('news_title', 255)->nullable();
            $table->string('news_slug', 255)->nullable();
            $table->string('news_title_link', 255)->nullable();
            $table->longText('news_description')->nullable();
            $table->string('news_thumbnails', 255)->nullable();
            $table->string('news_thumbnails_alt_name', 255)->nullable();
            $table->string('news_source', 255)->nullable();
            $table->string('news_source_link', 255)->nullable();
            $table->string('news_meta_title', 255)->nullable();
            $table->text('news_meta_keywords')->nullable();
            $table->longText('news_meta_description')->nullable();
            $table->integer('author_id')->nullable(); 
            $table->string('publish_date', 30)->nullable();
            $table->string('publish_time', 30)->nullable();
            $table->string('update_date', 30)->nullable();
            $table->string('update_time', 30)->nullable();
            $table->string('news_ip', 30)->nullable();
            $table->string('news_browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_breaking_news');
    }
};
