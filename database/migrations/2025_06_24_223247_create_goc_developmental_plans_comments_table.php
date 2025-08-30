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
        Schema::create('goc_developmental_plans_comments', function (Blueprint $table) {
            $table->id('dpcmt_id'); // Primary key: int(11) NOT NULL
            $table->unsignedInteger('dp_id')->nullable(); // Query ID: int(11) DEFAULT NULL
            $table->unsignedInteger('dpcmt_parent_id')->nullable(); // Query ID: int(11) DEFAULT NULL
            $table->unsignedInteger('dpcmt_replied_to_id')->nullable(); // replied to which comment that will be kept here 
            $table->unsignedInteger('u_id')->nullable(); // User ID: int(11) DEFAULT NULL
            $table->unsignedInteger('role_id')->nullable(); // Role ID: int(11) DEFAULT NULL
            $table->unsignedInteger('module_id')->nullable(); // Module ID: int(11) DEFAULT NULL
            $table->longText('dpcmt_desc')->nullable(); // Answer description: longtext DEFAULT NULL
            $table->string('dpcmt_date', 30)->nullable(); // Answer date: varchar(30) DEFAULT NULL
            $table->string('dpcmt_time', 30)->nullable(); // Answer time: varchar(30) DEFAULT NULL
            $table->string('dpcmt_ip', 30)->nullable(); // IP address: varchar(30) DEFAULT NULL
            $table->string('dpcmt_browser', 30)->nullable(); // Browser: varchar(30) DEFAULT NULL

        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_developmental_plans_comments');
    }
};

