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
        Schema::table('goc_resource', function (Blueprint $table) {
            $table->integer('res_view_count')->default('0')->after('res_attributes');
            $table->integer('res_page_count')->default('0')->after('res_view_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_resource', function (Blueprint $table) {
            //
        });
    }
};
