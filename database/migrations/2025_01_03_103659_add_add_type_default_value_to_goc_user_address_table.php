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
        Schema::table('goc_user_address', function (Blueprint $table) {
            $table->string('add_type')->default('Home')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_user_address', function (Blueprint $table) {
            $table->string('add_type')->default(null)->change(); // Set back to no default value or a previous default if needed
        });
    }
};
