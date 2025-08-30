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
        Schema::create('goc_blog_comment', function (Blueprint $table) {
            $table->id('cmt_id');
            $table->bigInteger('u_id')->nullable(); 
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->integer('blog_id')->nullable();
            $table->integer('parent_cmt_id')->nullable();
            $table->longText('cmt_msg')->nullable();
            $table->enum('cmt_visibility', ['Show', 'Hide'])->default('Show');
            $table->string('create_date', 30)->nullable();
            $table->string('create_time', 30)->nullable();
            $table->string('update_date', 30)->nullable();
            $table->string('update_time', 30)->nullable();
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_blog_comment');
    }
};
