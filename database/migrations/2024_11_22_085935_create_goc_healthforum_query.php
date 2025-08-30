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
        Schema::create('goc_healthforum_query', function (Blueprint $table) {
            $table->id('qry_id'); // Primary key: int(11) NOT NULL
            $table->unsignedInteger('u_id')->nullable(); // User ID: int(11) DEFAULT NULL
            $table->unsignedInteger('role_id')->nullable(); // Role ID: int(11) DEFAULT NULL
            $table->unsignedInteger('module_id')->nullable(); // Module ID: int(11) DEFAULT NULL
            $table->longText('qry_title')->nullable(); // Query title: longtext DEFAULT NULL
            $table->longText('qry_desc')->nullable(); // Query description: longtext DEFAULT NULL
            $table->string('qry_category', 255)->nullable(); // Query category: varchar(255) DEFAULT NULL
            $table->string('qry_date', 30)->nullable(); // Query date: varchar(30) DEFAULT NULL
            $table->string('qry_time', 30)->nullable(); // Query time: varchar(30) DEFAULT NULL
            $table->string('qry_ip', 30)->nullable(); // IP address: varchar(30) DEFAULT NULL
            $table->string('qry_browser', 30)->nullable(); // Browser: varchar(30) DEFAULT NULL


            // Foreign key constraints (if applicable)
            // $table->foreign('u_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_healthforum_query');
    }
};
