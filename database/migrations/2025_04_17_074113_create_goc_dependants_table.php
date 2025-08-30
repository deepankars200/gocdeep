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
        Schema::create('goc_dependants', function (Blueprint $table) {
            $table->id('dependant_id');
            $table->integer('u_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('role_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('module_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('dependant_profile_image', 255)->nullable(); // PAN card image path
            $table->string('dependant_name', 255)->nullable();
            $table->string('your_relation_with_dependant', 255)->nullable();
            $table->string('dependant_dob', 255)->nullable();
            $table->string('dependant_blood_group', 255)->nullable();
            $table->string('dependant_gender', 255)->nullable();
            $table->string('date', 30)->nullable();
            $table->string('time', 30)->nullable();
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_dependants');
    }
};
