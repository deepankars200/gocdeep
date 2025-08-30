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
        Schema::table('goc_order', function (Blueprint $table) {
            $table->bigInteger('coupon_id')->nullable()->after('price'); // `bigint(20) NOT NULL`
            $table->string('coupon_code', 300)->nullable()->after('coupon_id'); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_discount_type', 300)->nullable()->after('coupon_code'); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_discount_value', 300)->nullable()->after('coupon_discount_type'); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_discount_on_this_order', 300)->nullable()->after('coupon_discount_value'); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_total_discount', 300)->nullable()->after('coupon_discount_on_this_order'); // `varchar(300) DEFAULT NULL`       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->dropColumn('coupon_id');
            $table->dropColumn('coupon_code');
            $table->dropColumn('coupon_discount_type');
            $table->dropColumn('coupon_discount_value');
            $table->dropColumn('coupon_discount_on_this_order');
            $table->dropColumn('coupon_total_discount');
            
        });
    }
};
