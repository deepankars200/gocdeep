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
        Schema::table('goc_temp_user', function (Blueprint $table) {
            $table->enum('temp_otp_status', ['Sent', 'Unsent'])->default('Unsent')->after('temp_otp'); // OTP status
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_temp_user', function (Blueprint $table) {
            //
        });
    }
};
