<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up(): void
    {
        Schema::create('goc_healthforumquery_answer', function (Blueprint $table) {
            $table->id('ans_id'); // Primary key: int(11) NOT NULL
            $table->unsignedInteger('u_id')->nullable(); // User ID: int(11) DEFAULT NULL
            $table->unsignedInteger('role_id')->nullable(); // Role ID: int(11) DEFAULT NULL
            $table->unsignedInteger('module_id')->nullable(); // Module ID: int(11) DEFAULT NULL
            $table->unsignedInteger('qry_id')->nullable(); // Query ID: int(11) DEFAULT NULL
            $table->longText('ans_desc')->nullable(); // Answer description: longtext DEFAULT NULL
            $table->string('ans_date', 30)->nullable(); // Answer date: varchar(30) DEFAULT NULL
            $table->string('ans_time', 30)->nullable(); // Answer time: varchar(30) DEFAULT NULL
            $table->string('ans_ip', 30)->nullable(); // IP address: varchar(30) DEFAULT NULL
            $table->string('ans_browser', 30)->nullable(); // Browser: varchar(30) DEFAULT NULL

            // Foreign key constraints (if needed, modify table names accordingly)
            // $table->foreign('u_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('qry_id')->references('qry_id')->on('goc_queries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_healthforumquery_answer');
    }
};
