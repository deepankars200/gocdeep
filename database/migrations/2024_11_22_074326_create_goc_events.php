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
        Schema::create('goc_events', function (Blueprint $table) {
            $table->id('event_id');
            $table->string('event_title', 255);
            $table->string('event_banner_folder', 255)->nullable();
            $table->string('event_banner', 255);
            $table->boolean('is_default_banner')->default(1);
            $table->longText('event_description')->nullable();
            $table->string('event_timezone', 255)->nullable();
            $table->string('event_start_timing', 255);
            $table->string('event_end_timing', 255);
            $table->enum('ticket_type', ['Paid', 'Free'])->default('Free');
            $table->unsignedBigInteger('ticket_price');
            $table->string('capacity', 255)->default('unlimited');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->boolean('event_privacy')->default(1);
            $table->string('event_payment', 255)->default('Free');
            $table->enum('event_location_type', ['virtual', 'physical'])->default('virtual');
            $table->string('virtual_event_link', 510);
            $table->string('event_address', 255)->nullable();
            $table->string('event_city', 255)->nullable();
            $table->string('event_state', 255)->nullable();
            $table->string('event_country', 255)->nullable();
            $table->string('event_pincode', 255)->nullable();
            $table->boolean('is_deleted')->default(0);
            $table->unsignedBigInteger('created_by'); // Consider adding foreign key if necessary
            $table->boolean('is_approval_required')->default(0);
            $table->enum('event_type', ['online', 'offline'])->default('offline');
            $table->string('theme_name', 255)->nullable();
            $table->string('theme_color_code', 255)->nullable();
            $table->string('theme_font_family', 255)->nullable();
            $table->string('theme_font_size', 255)->nullable();
            $table->string('theme_display_type', 255)->nullable();
            $table->string('theme_background_media', 255)->nullable();
            $table->boolean('is_removed_by_admin')->default(0);
            $table->string('date', 255)->nullable();
            $table->string('time', 255)->nullable();
            $table->string('ip', 255)->nullable();
            $table->string('browser', 255)->nullable();
            $table->boolean('is_registration_closed')->default(0);
            $table->string('registration_close_date', 255)->nullable();
            $table->boolean('is_cancelled')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_events');
    }
};