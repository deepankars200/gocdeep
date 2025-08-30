<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('goc_user_address', function (Blueprint $table) {
            $table->string('email', 255)->nullable()->after('add_browser'); // Add email column
            $table->boolean('is_delivery_address')->default(false)->after('email'); // Add is_delivery_address column
        });
    }

    public function down(): void
    {
        Schema::table('goc_user_address', function (Blueprint $table) {
            $table->dropColumn(['email', 'is_delivery_address']); // Remove added columns
        });
    }
};
