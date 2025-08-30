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
        Schema::table('goc_health_records_comments', function (Blueprint $table) {
            $table->unsignedInteger('hrcmt_replied_to_id')->nullable()->after('hrcmt_parent_id'); // replied to which comment that will be kept here 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_health_records_comments', function (Blueprint $table) {
            $table->dropColumn('hrcmt_replied_to_id');
        });
    }
};
