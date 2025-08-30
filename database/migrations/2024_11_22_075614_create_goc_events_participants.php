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
        Schema::create('goc_events_participants', function (Blueprint $table) {
            $table->id('p_id'); // bigint(20) NOT NULL
            $table->unsignedBigInteger('p_event_id'); // bigint(20) NOT NULL
            $table->unsignedBigInteger('p_user_id')->nullable(); // bigint(20) UNSIGNED DEFAULT NULL
            $table->string('p_f_name', 255); // varchar(255) NOT NULL
            $table->string('p_l_name', 255); // varchar(255) NOT NULL
            $table->string('p_mobile', 10)->nullable(); // varchar(10) DEFAULT NULL
            $table->string('p_email', 255); // varchar(255) NOT NULL
            $table->enum('p_gender', ['male', 'female', 'others']); // enum('male','female','others') NOT NULL
            $table->string('p_dob', 255)->nullable(); // varchar(255) DEFAULT NULL
            $table->enum('p_approval_status', ['Pending', 'Approved', 'Rejected'])->default('Pending'); // enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending'
            $table->string('p_role', 255)->default('participant'); // varchar(255) NOT NULL DEFAULT 'participant'
            $table->boolean('p_is_participant')->default(0); // tinyint(1) NOT NULL DEFAULT 0
            $table->boolean('is_invited_participant')->default(0); // tinyint(1) NOT NULL DEFAULT 0
            $table->boolean('p_is_host')->default(0); // tinyint(1) NOT NULL DEFAULT 0
            $table->boolean('show_host_on_event')->default(0); // tinyint(1) NOT NULL DEFAULT 0
            $table->boolean('is_checkedin')->default(0); // tinyint(1) NOT NULL DEFAULT 0
            $table->timestamp('created_at')->useCurrent(); // datetime DEFAULT current_timestamp()
            $table->string('date', 255)->nullable(); // varchar(255) DEFAULT NULL
            $table->string('time', 255)->nullable(); // varchar(255) DEFAULT NULL
            $table->string('ip', 255)->nullable(); // varchar(255) DEFAULT NULL
            $table->string('browser', 255)->nullable(); // varchar(255) DEFAULT NULL

        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_events_participants');
    }
};
