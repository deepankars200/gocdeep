<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE goc_professional_and_bussiness_subcategory CHANGE `pb_sub_cat_date` `pb_sub_cat_create_date` VARCHAR(30) NULL");
        DB::statement("ALTER TABLE goc_professional_and_bussiness_subcategory CHANGE `pb_sub_cat_time` `pb_sub_cat_update_date` VARCHAR(30) NULL");
    }
    
    public function down(): void
    {
        DB::statement("ALTER TABLE goc_professional_and_bussiness_subcategory CHANGE `pb_sub_cat_create_date` `pb_sub_cat_date` VARCHAR(30) NULL");
        DB::statement("ALTER TABLE goc_professional_and_bussiness_subcategory CHANGE `pb_sub_cat_update_date` `pb_sub_cat_time` VARCHAR(30) NULL");
    }
};
