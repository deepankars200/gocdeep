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
        Schema::create('goc_like_activity', function (Blueprint $table) {
            $table->id('l_id');
            $table->integer('u_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->string('source', 255)->nullable();
            $table->bigInteger('source_id')->nullable();
            $table->integer('l_category')->nullable();
            $table->string('l_date', 50)->nullable();
            $table->string('l_time', 50)->nullable();
            $table->string('l_ip', 50)->nullable();
            $table->string('l_browser', 50)->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_like_activity');
    }
};
