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
        Schema::table('goc_review_rating_gallery', function (Blueprint $table) {
            $table->string('rimg_type', 255)->nullable()->after('rimg_r_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_review_rating_gallery', function (Blueprint $table) {
            //
        });
    }
};
