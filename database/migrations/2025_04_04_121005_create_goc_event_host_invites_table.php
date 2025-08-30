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
        Schema::create('goc_event_host_invites', function (Blueprint $table) {
            $table->id('h_id'); // bigint(20) NOT NULL
            $table->unsignedBigInteger('h_event_id'); // bigint(20) NOT NULL
            $table->unsignedBigInteger('h_invited_u_id'); // bigint(20) UNSIGNED NOT NULL
            $table->unsignedBigInteger('h_invited_participant_id')->nullable(); // bigint(20) UNSIGNED NOT NULL
            $table->unsignedBigInteger('h_invite_by_u_id'); // bigint(20) UNSIGNED NOT NULL
            $table->unsignedBigInteger('h_invite_by_participant_id')->nullable(); // bigint(20) UNSIGNED NOT NULL
            $table->enum('h_invite_status', ['Pending', 'Approved', 'Rejected'])->default('Pending'); // enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending'
            $table->boolean('h_show_host_on_event')->default(0); // tinyint(1) NOT NULL DEFAULT 0
            $table->string('h_role', 255)->default('participant'); // varchar(255) NOT NULL DEFAULT 'participant'
            $table->timestamp('created_at')->useCurrent(); // datetime DEFAULT current_timestamp()
            $table->string('updated_at', 255)->nullable(); // varchar(255) DEFAULT NULL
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
        Schema::dropIfExists('goc_event_host_invites');
    }
};
