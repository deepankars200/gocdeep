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
        Schema::table('users', function (Blueprint $table) {
            $table->string('temp_otp', 100)->nullable()->after('designation');
            $table->string('temp_otp_status', 100)->default('Unsent')->nullable()->after('temp_otp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('temp_otp', 100)->nullable()->after('designation');
            $table->string('temp_otp_status', 100)->default('Unsent')->nullable()->after('temp_otp');
        });
    }
};
