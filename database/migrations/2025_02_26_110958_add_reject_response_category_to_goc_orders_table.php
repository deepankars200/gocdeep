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
        Schema::table('goc_order', function (Blueprint $table) {
            $table->text('reject_response_category')->nullable()->after('status');
            $table->longText('reject_response_msg')->nullable()->after('reject_response_category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->text('reject_response_category')->nullable()->after('status');
            $table->longText('reject_response_msg')->nullable()->after('reject_response_category');
        });
    }
};
