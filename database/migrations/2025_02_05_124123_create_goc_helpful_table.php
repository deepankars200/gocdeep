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
        Schema::create('goc_helpful', function (Blueprint $table) {
            $table->id('hf_id');
            $table->bigInteger('u_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->integer('hf_msg_id')->nullable(false);
            $table->string('hf_msg_source',255)->nullable(false);
            $table->integer('hf_count')->default('0');
            $table->enum('hf_msg_rsponse',['Yes','No'])->nullable(false);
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
        Schema::dropIfExists('goc_helpful');
    }
};
