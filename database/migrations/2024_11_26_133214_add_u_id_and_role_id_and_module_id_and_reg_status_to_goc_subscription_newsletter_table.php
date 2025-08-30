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
        Schema::table('goc_subscription_newsletter', function (Blueprint $table) {
            $table->unsignedBigInteger('u_id')->after('news_scriber_id'); // User ID
            $table->unsignedInteger('role_id')->after('u_id'); // Role ID
            $table->unsignedInteger('module_id')->after('role_id');; // Module ID
            $table->enum('reg_status', ['unregistered', 'registered'])->default('unregistered')->after('news_source'); // Registration status
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_subscription_newsletter', function (Blueprint $table) {
            //
        });
    }
};
