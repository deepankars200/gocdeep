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
        Schema::create('goc_blogs', function (Blueprint $table) {
            $table->id('blog_id'); // `int(11) NOT NULL`
            $table->string('blog_name', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('blog_slug', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->longText('blog_description')->nullable(); // `longtext DEFAULT NULL`
            $table->string('blog_thumbnail', 100)->nullable(); // `varchar(100) DEFAULT NULL`
            $table->text('image_type')->nullable(); // `text DEFAULT NULL`
            $table->string('thumbnail_alt_name', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->integer('blog_author_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('image_source', 100)->nullable(); // `varchar(100) DEFAULT NULL`
            $table->longText('blog_reference_description')->nullable(); // `longtext DEFAULT NULL`
            $table->longText('blog_disclaimer_description')->nullable(); // `longtext DEFAULT NULL`
            $table->string('blog_meta_title', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->text('blog_meta_keywords')->nullable(); // `text DEFAULT NULL`
            $table->longText('blog_meta_description')->nullable(); // `longtext DEFAULT NULL`
            $table->enum('blog_allow_comments', ['Yes', 'No'])->default('No'); // `enum('Yes','No') NOT NULL DEFAULT 'No'`
            $table->enum('blog_approve_comments', ['Yes', 'No'])->default('No'); // `enum('Yes','No') NOT NULL DEFAULT 'No'`
            $table->string('blog_status', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('interest_id', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->integer('category_id')->default(0); // `int(11) NOT NULL DEFAULT 0`
            $table->string('tags', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->integer('header')->default(0); // `int(10) NOT NULL DEFAULT 0`
            $table->integer('feature')->default(0); // `int(10) NOT NULL DEFAULT 0`
            $table->enum('blogs_top_read', ['Yes', 'No'])->default('No'); // `enum('Yes','No') DEFAULT 'No'`
            $table->string('blogs_publish_dt', 50)->nullable(); // `varchar(50) DEFAULT NULL`
            $table->string('date', 50)->nullable(false); // `varchar(50) NOT NULL`
            $table->string('time', 50)->nullable(false); // `varchar(50) NOT NULL`
            $table->string('blogs_update_date', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('blogs_update_time', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('ip', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('browser', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('review', 255)->default('Pending'); // `varchar(255) NOT NULL DEFAULT 'Pending'`
            $table->enum('blog_visibility', ['Show', 'Hide'])->default('Show'); // `enum('Show','Hide') NOT NULL DEFAULT 'Show'`
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_blogs');
    }
};
