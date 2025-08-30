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
    Schema::create('goc_customer_gst_details', function (Blueprint $table) {
        $table->id('gst_id');
        $table->integer('u_id')->nullable();
        $table->integer('role_id')->nullable();
        $table->integer('module_id')->nullable();
        $table->string('gst_number', 255);
        $table->string('company_name',255);
        $table->string('date',50);
        $table->string('time',50);
        $table->string('ip',50);
        $table->string('browser',50);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_customer_gst_details');
    }
};
