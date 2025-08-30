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
        Schema::create('goc_dependants_activity_log', function (Blueprint $table) {
            $table->id('activity_log_id'); // `int(11) NOT NULL`
            $table->integer('u_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('role_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('module_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('user_name', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('activity_type', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->text('activity_notes')->nullable(); // `text DEFAULT NULL`
            $table->integer('id')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('id_source', 255)->nullable(); // `varchar(255) DEFAULT NULL`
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
        Schema::dropIfExists('goc_dependants_activity_log');
    }
};
