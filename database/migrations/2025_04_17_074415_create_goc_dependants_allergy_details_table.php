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
        Schema::create('goc_dependants_allergy_details', function (Blueprint $table) {
            $table->id('dad_id');
            $table->bigInteger('dad_dependant_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('dad_food_allergy_name', 255)->nullable();
            $table->string('dad_medication_allergy_name', 255)->nullable();
            $table->string('dad_enviormental_allergy_name', 255)->nullable();
            $table->string('dad_reaction_type', 255)->nullable();
            $table->string('dad_first_response', 255)->nullable();
            $table->integer('u_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('role_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('module_id')->nullable(); // `int(11) DEFAULT NULL`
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
        Schema::dropIfExists('goc_dependants_allergy_details');
    }
};
