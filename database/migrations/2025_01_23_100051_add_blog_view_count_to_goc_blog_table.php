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
            $table->integer('blog_view_count')->default('0')->after('blogs_publish_dt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_blogs', function (Blueprint $table) {
            //
        });
    }
};
