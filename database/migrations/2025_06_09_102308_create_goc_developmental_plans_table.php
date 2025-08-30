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
        Schema::create('goc_developmental_plans', function (Blueprint $table) {
            $table->id('dp_id'); // `int(11) NOT NULL`
            $table->string('dp_type', 255)->nullable(); // `varchar(255) DEFAULT NULL ADL,IEPs,IAPs,IDPs`
            $table->string('dp_adl_categroy',255)->nullable();
            $table->string('dp_adl_list',255)->nullable();
            $table->string('dp_others',255)->nullable();
            $table->string('dp_activities_planned',255)->nullable();
            $table->string('dp_comments',255)->nullable();
            $table->enum('dp_tracking_frequency', ['weekly', 'monthly', 'yearly'])->nullable();
            $table->string('dp_current_status',255);
            $table->integer('dp_for')->nullable(); // `varchar(255) DEFAULT NULL`
            $table->integer('dp_for_resource')->nullable(); // `varchar(255) DEFAULT NULL`
            $table->boolean('is_for_self')->default(false);
            $table->integer('u_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('role_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('module_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('date', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('time', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('ip', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('browser', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_developmental_plans');
    }
};
