<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('goc_product_gallery', function (Blueprint $table) {
            if (!Schema::hasColumn('goc_product_gallery', 'product_id')) {
                $table->unsignedBigInteger('product_id');

                // Add foreign key constraint
                $table->foreign('product_id')->references('product_id')->on('goc_product')->onDelete('cascade');
            }
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_product_gallery', function (Blueprint $table) {
            //
        });
    }
};
