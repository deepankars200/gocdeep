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
        Schema::table('goc_resource_review_and_rating', function (Blueprint $table) {
            $table->string('r_update_date', 30)->nullable()->after('r_time');
            $table->string('r_update_time', 30)->nullable()->after('r_update_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_resource_review_and_rating', function (Blueprint $table) {
            $table->string('r_update_date', 30)->nullable()->after('r_time');
            $table->string('r_update_time', 30)->nullable()->after('r_update_date');
        });
    }
};
