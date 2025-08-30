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
        Schema::create('user_login_history', function (Blueprint $table) {
            $table->id('login_history_id');
            $table->integer('u_id')->nullable(); 
            $table->string('login_date', 255)->nullable();
            $table->string('login_time', 255)->nullable();
            $table->string('logout_date', 30)->nullable();
            $table->string('logout_time', 30)->nullable();
            $table->string('login_ip', 255)->nullable();
            $table->string('login_browser', 255)->nullable();
            $table->string('login_os', 255)->nullable();
            $table->string('login_city', 255)->nullable();
            $table->string('login_state', 255)->nullable();
            $table->string('login_zipcode', 255)->nullable();
            $table->string('login_country', 255)->nullable();
            $table->string('coordinate_x', 255)->nullable();
            $table->string('coordinate_y', 255)->nullable();
            $table->enum('login_status', ['0', '1'])->default('1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_login_history');
    }
};
