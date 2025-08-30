<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::table('goc_wishlist', function (Blueprint $table) {
        //     $table->renameColumn('user_id', 'u_id');
        // });
        Schema::table('goc_wishlist', function (Blueprint $table) {
            DB::statement('ALTER TABLE goc_wishlist CHANGE user_id u_id BIGINT UNSIGNED NOT NULL;');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_wishlist', function (Blueprint $table) {
            //
        });
    }
};
