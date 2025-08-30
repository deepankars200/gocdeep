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
        Schema::create('goc_coupon_tc', function (Blueprint $table) {
            $table->id('tc_id'); // `bigint(20) NOT NULL`
            $table->unsignedBigInteger('tc_coupon_id')->nullable(); // `bigint(20) DEFAULT NULL`
            $table->longText('tc_details')->nullable(); // `longtext DEFAULT NULL`
            $table->string('tc_date', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('tc_time', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('tc_ip', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('tc_browser', 30)->nullable(); // `varchar(30) DEFAULT NULL`

        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_coupon_tc');
    }
};
