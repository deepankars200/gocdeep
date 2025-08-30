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
            $table->enum('set_as_primary',['True','False'])->default('False')->after('add_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_user_address', function (Blueprint $table) {
            //
        });
    }
};
