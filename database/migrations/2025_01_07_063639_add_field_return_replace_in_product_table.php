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
        Schema::table('goc_product', function (Blueprint $table) {
            $table->dropColumn('is_return_allowed');
            $table->string('return_replace', 50)->nullable()->after('is_customization');
            $table->integer('rr_timeline')->default(0)->after('return_replace');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_product', function (Blueprint $table) {
            //
        });
    }
};
