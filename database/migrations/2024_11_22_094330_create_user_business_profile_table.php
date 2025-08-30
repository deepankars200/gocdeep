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
        Schema::create('user_business_profile', function (Blueprint $table) {
            $table->id('bus_id');
            $table->integer('u_id');
            $table->integer('role_id');
            $table->integer('module_id');
            $table->string('bus_name', 255)->nullable();
            $table->string('bus_status', 255)->nullable();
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
        Schema::dropIfExists('user_business_profile');
    }
};
