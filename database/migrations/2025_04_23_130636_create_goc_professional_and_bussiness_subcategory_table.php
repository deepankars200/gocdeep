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
        Schema::create('goc_professional_and_bussiness_subcategory', function (Blueprint $table) {
            $table->id('pb_sub_cat_id');
            $table->string('pb_sub_parent_role', 255)->nullable();
            $table->string('pb_category', 255)->nullable();
            $table->string('pb_sub_category', 255)->nullable();
            $table->string('pb_sub_cat_date', 30)->nullable(); 
            $table->string('pb_sub_cat_time', 30)->nullable(); 
            $table->string('pb_sub_cat_ip', 30)->nullable(); 
            $table->string('pb_sub_cat_browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_professional_and_bussiness_subcategory');
    }
};
