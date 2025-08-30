<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up(): void
    {
        Schema::create('goc_coupon', function (Blueprint $table) {
            $table->id('coupon_id'); // `bigint(20) NOT NULL`
            $table->string('coupon_title', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_slug', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->longText('coupon_desc')->nullable(); // `longtext DEFAULT NULL`
            $table->string('coupon_off_type', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_off_value', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_validity', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_code', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_applicable_category', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_applicable_sub_category', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_auto_applicable', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_applicable_limit', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_meta_title', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_meta_keywords', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_meta_description', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_status', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('coupon_publish_date', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('coupon_create_date', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('coupon_create_time', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('coupon_update_date', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('coupon_update_time', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('coupon_ip', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('coupon_browser', 30)->nullable(); // `varchar(30) DEFAULT NULL`

        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_coupon');
    }
};
