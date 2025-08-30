<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up():void
    {
        Schema::create('goc_temp_user', function (Blueprint $table) {
            $table->id('signup_id'); // Auto-incrementing primary key
            $table->string('signup_via', 100)->nullable();
            $table->string('temp_otp', 100)->nullable();
            $table->string('temp_otp_verified', 100)->nullable();
            $table->string('user_created', 100)->nullable();
            $table->string('date', 100)->nullable();
            $table->string('time', 100)->nullable();
            $table->string('ip', 100)->nullable();
            $table->string('browser', 100)->nullable();
        });
    }


    public function down():void
    {
        Schema::dropIfExists('goc_temp_user');
    }
};
