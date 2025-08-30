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
            $table->enum('product_visibility', ['Yes', 'No'])->default('yes')->change();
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
