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
        Schema::table('goc_blogs', function (Blueprint $table) {
            $table->string('review', 255)->default('Pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_blogs', function (Blueprint $table) {
            $table->string('review', 255)->default('Pending')->change();
        });
    }
};
