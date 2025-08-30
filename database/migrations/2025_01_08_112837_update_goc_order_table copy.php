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
            // Add the new column with the desired name
            $table->unsignedInteger('item_id')->nullable()->after('module_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_order', function (Blueprint $table) {
            // Drop the new column
            $table->dropColumn('item_id');
        });
    }
};
