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
        // Drop the table if it already exists
        Schema::dropIfExists('goc_coupon');
        
        Schema::create('goc_coupon', function (Blueprint $table) {
            $table->id('coupon_id'); // `bigint(20) NOT NULL`
            $table->string('item_category')->nullable();
            $table->string('coupon_code', 300)->nullable()->unique(); // `varchar(300) DEFAULT NULL`
            $table->longText('coupon_desc')->nullable(); // `longtext DEFAULT NULL`
            $table->string('coupon_slug', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('discount_type', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('discount_value', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('minimum_cart_value', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('selected_category', 510)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('selected_brand', 510)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('selected_products', 510)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_publish_date', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('expiry_date', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('usage_limit', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('usage_count', 300)->default(0); // `varchar(300) DEFAULT NULL`
            $table->string('location', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('loyality_point_required', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('subscription_type', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('occassion_type', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('user_specific', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->boolean('auto_applicable')->default(false);
            $table->string('coupon_meta_title', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_meta_keywords', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->string('coupon_meta_description', 300)->nullable(); // `varchar(300) DEFAULT NULL`
            $table->integer('created_by')->nullable(); // `int(11) DEFAULT NULL`
            $table->string('date', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('time', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('ip', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('browser', 30)->nullable(); // `varchar(30) DEFAULT NULL`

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
