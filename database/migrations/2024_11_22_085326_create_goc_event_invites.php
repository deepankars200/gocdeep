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
        Schema::create('goc_event_invites', function (Blueprint $table) {
            $table->id('invite_id'); // bigint(20) NOT NULL
            $table->unsignedBigInteger('event_id'); // bigint(20) NOT NULL
            $table->string('invite_email', 255)->nullable(); // varchar(255) DEFAULT NULL
            $table->string('invite_name', 255)->nullable(); // varchar(255) DEFAULT NULL
            $table->boolean('invite_accepted')->default(0); // tinyint(1) NOT NULL DEFAULT 0
            $table->string('invite_date', 30)->nullable(); // varchar(30) DEFAULT NULL
            $table->string('invite_time', 30)->nullable(); // varchar(30) DEFAULT NULL
            $table->string('invite_ip', 30)->nullable(); // varchar(30) DEFAULT NULL
            $table->string('invite_browser', 30)->nullable(); // varchar(30) DEFAULT NULL

            // Define foreign key for event_id
            $table->foreign('event_id')->references('event_id')->on('goc_events')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_event_invites');
    }
};
