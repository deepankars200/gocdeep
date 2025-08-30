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
        Schema::create('goc_professional_user', function (Blueprint $table) {
            $table->id('prof_id');
            $table->integer('u_id');
            $table->integer('role_id');
            $table->integer('module_id');
            $table->string('primary_category')->nullable();
            $table->string('sub_category')->nullable();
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
        Schema::dropIfExists('goc_professional_user');
    }
};
