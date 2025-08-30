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
        Schema::create('goc_medication', function (Blueprint $table) {
            $table->id('md_id'); // `int(11) NOT NULL`
            $table->integer('md_hr_id')->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('md_prescribing_doctor', 255)->nullable(); // `varchar(255) DEFAULT NULL ADL,IEPs,IAPs,IDPs`
            $table->string('md_medication_name',255)->nullable();
            $table->string('md_purpose',255)->nullable();
            $table->string('md_start_date', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->boolean('md_is_ongoing')->default(false);
            $table->string('md_end_date', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('md_expected_results',255)->nullable();
            $table->string('md_side_effect_suggestions',255)->nullable();
            $table->integer('md_for')->nullable(); // `varchar(255) DEFAULT NULL`
            $table->integer('md_for_resource')->nullable(); // `varchar(255) DEFAULT NULL`
            $table->boolean('is_for_self')->default(false);
            $table->integer('u_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('role_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('module_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('date', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('time', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('ip', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('browser', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_medication');
    }
};
