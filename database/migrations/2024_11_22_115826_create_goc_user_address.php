<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up():void
    {
        Schema::create('goc_user_address', function (Blueprint $table) {
            $table->id('add_id'); // Auto-incrementing primary key
            $table->unsignedBigInteger('u_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->string('add_u_name', 255)->nullable();
            $table->string('add_ph_no', 30)->nullable();
            $table->string('add_pincode', 30)->nullable();
            $table->string('add_locality', 255)->nullable();
            $table->string('add_area_street', 255)->nullable();
            $table->string('add_dtcity', 255)->nullable();
            $table->string('add_state', 255)->nullable();
            $table->longText('add_landmark')->nullable();
            $table->string('add_alt_phone', 30)->nullable();
            $table->string('add_type', 30)->nullable();
            $table->string('add_create_date', 30)->nullable();
            $table->string('add_create_time', 30)->nullable();
            $table->string('add_update_date', 30)->nullable();
            $table->string('add_update_time', 30)->nullable();
            $table->string('add_ip', 30)->nullable();
            $table->string('add_browser', 30)->nullable();
        });
    }


    public function down():void
    {
        Schema::dropIfExists('goc_user_address');
    }
};
