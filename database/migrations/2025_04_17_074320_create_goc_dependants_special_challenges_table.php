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
        Schema::create('goc_dependants_special_challenges', function (Blueprint $table) {
            $table->id('dsc_id');
            $table->bigInteger('dsc_dependant_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('dsc_special_challanges_name', 255)->nullable();
            $table->string('dsc_remarks', 255)->nullable();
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
        Schema::dropIfExists('goc_dependants_special_challenges');
    }
};
