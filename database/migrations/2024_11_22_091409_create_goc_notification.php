<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_notification', function (Blueprint $table) {
            $table->id('notf_id'); // Primary key
            $table->string('notf_title', 255)->nullable(); // Notification title
            $table->string('notf_slug', 255)->nullable(); // Notification slug
            $table->longText('notf_desc')->nullable(); // Notification description
            $table->string('notf_image', 255)->nullable(); // Image associated with the notification
            $table->string('notf_type', 255)->nullable(); // Type of notification
            $table->string('notf_create_date', 30)->nullable(); // Creation date
            $table->string('notf_create_time', 30)->nullable(); // Creation time
            $table->string('notf_update_date', 30)->nullable(); // Update date
            $table->string('notf_update_time', 30)->nullable(); // Update time
            $table->string('notf_resend_date', 30)->nullable(); // Resend date
            $table->string('notf_resend_time', 30)->nullable(); // Resend time
            $table->string('notf_ip', 30)->nullable(); // IP address
            $table->string('notf_browser', 30)->nullable(); // Browser details
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_notification');
    }
};
