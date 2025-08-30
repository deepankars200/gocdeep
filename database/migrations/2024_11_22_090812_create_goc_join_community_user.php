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
        Schema::create('goc_join_community_user', function (Blueprint $table) {
            $table->id('user_id'); // Primary key
            $table->string('user_fullname', 100)->nullable(); // Full name
            $table->string('user_slug', 255)->nullable(); // User slug
            $table->string('user_email', 100)->nullable(); // Email
            $table->string('user_pcountryCode', 50)->nullable(); // Personal country code
            $table->string('user_pnumber', 50)->nullable(); // Personal number
            $table->string('user_wcountryCode', 50)->nullable(); // Work country code
            $table->string('user_wnumber', 50)->nullable(); // Work number
            $table->string('user_country', 255)->nullable(); // Country
            $table->string('user_pincode', 100)->nullable(); // Pincode
            $table->string('user_city', 100)->nullable(); // City
            $table->string('user_state', 100)->nullable(); // State
            $table->string('user_describe_best', 255)->nullable(); // Best description of the user
            $table->string('prof_profession', 255)->nullable(); // Profession
            $table->string('prof_specialization', 255)->nullable(); // Specialization
            $table->string('bus_business_name', 255)->nullable(); // Business name
            $table->string('bus_business_type', 255)->nullable(); // Business type
            $table->string('bus_service_offer', 255)->nullable(); // Services offered
            $table->longText('bus_url')->nullable(); // Business URL
            $table->string('user_Join_Adv_Panel', 20)->nullable(); // Join Advisory Panel
            $table->string('user_contri_article', 20)->nullable(); // Contribute article
            $table->string('user_HowElseSupport', 20)->nullable(); // Other support options
            $table->string('date', 50)->nullable(); // Date
            $table->string('time', 50)->nullable(); // Time
            $table->string('ip', 50)->nullable(); // IP address
            $table->string('browser', 50)->nullable(); // Browser
        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_join_community_user');
    }
};
