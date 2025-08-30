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
        Schema::create('goc_health_records', function (Blueprint $table) {
            $table->id('hr_id'); // `int(11) NOT NULL`
            $table->string('hr_title', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->integer('hr_for')->nullable(); // `varchar(255) DEFAULT NULL`
            $table->integer('hr_for_resource')->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('hr_type',255)->nullable(); // `text DEFAULT NULL`
            $table->string('hr_comments',255)->nullable(); // `text DEFAULT NULL`
            $table->string('hr_file')->nullable();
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
        Schema::dropIfExists('goc_health_records');
    }
};
