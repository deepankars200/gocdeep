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
            $table->enum('uploaded_by',['Admin','User'])->default('Admin')->after('res_contributor');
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
