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
        Schema::create('z_role_config', function (Blueprint $table) {
            $table->id('role_id');
            $table->integer('module_id')->nullable();
            $table->string('role_name', 255)->nullable();
            $table->string('article_management', 50)->nullable();
            $table->string('subscription_management', 50)->nullable();
            $table->string('resource_management', 50)->nullable();
            $table->string('product_management', 50)->nullable();
            $table->string('order_management', 50)->nullable();
            $table->string('customer_management', 50)->nullable();
            $table->string('review_management', 50)->nullable();
            $table->string('q_a_management', 50)->nullable();
            $table->string('gift_card_management', 50)->nullable();
            $table->string('prom_disc_management', 50)->nullable();
            $table->string('inventory_management', 50)->nullable();
            $table->string('recomm_engine_management', 50)->nullable();
            $table->string('user_management', 50)->nullable();
            $table->string('logistics_management', 50)->nullable();
            $table->string('setting_management', 50)->nullable();
            $table->string('date', 30)->nullable();
            $table->string('time', 30)->nullable();
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('z_role_config');
    }
};
