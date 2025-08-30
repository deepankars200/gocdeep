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
        Schema::create('goc_resource_review_and_rating', function (Blueprint $table) {
            $table->id('r_id'); 
            $table->integer('u_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->integer('res_id')->nullable();
            $table->longText('r_title')->nullable();
            $table->longText('r_msg')->nullable();
            $table->string('r_rating', 100)->nullable();
            $table->string('r_date', 30)->nullable();
            $table->string('r_time', 30)->nullable();
            $table->string('r_ip', 30)->nullable();
            $table->string('r_browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_review_and_rating');
    }
};
