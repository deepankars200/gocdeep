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
        Schema::create('goc_health_records_comments', function (Blueprint $table) {
            $table->id('hrcmt_id'); // Primary key: int(11) NOT NULL
            $table->unsignedInteger('hr_id')->nullable(); // Query ID: int(11) DEFAULT NULL
            $table->unsignedInteger('hrcmt_parent_id')->nullable(); // Query ID: int(11) DEFAULT NULL
            $table->unsignedInteger('u_id')->nullable(); // User ID: int(11) DEFAULT NULL
            $table->unsignedInteger('role_id')->nullable(); // Role ID: int(11) DEFAULT NULL
            $table->unsignedInteger('module_id')->nullable(); // Module ID: int(11) DEFAULT NULL
            $table->longText('hrcmt_desc')->nullable(); // Answer description: longtext DEFAULT NULL
            $table->string('hrcmt_date', 30)->nullable(); // Answer date: varchar(30) DEFAULT NULL
            $table->string('hrcmt_time', 30)->nullable(); // Answer time: varchar(30) DEFAULT NULL
            $table->string('hrcmt_ip', 30)->nullable(); // IP address: varchar(30) DEFAULT NULL
            $table->string('hrcmt_browser', 30)->nullable(); // Browser: varchar(30) DEFAULT NULL

        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_health_records_comments');
    }
};
