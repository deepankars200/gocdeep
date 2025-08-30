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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('t_id');
            $table->string('transaction_id');
            $table->string('platform_name');
            $table->string('method');
            $table->string('currency');
            $table->integer('u_id')->nullable();
            $table->integer('role_id')->nullable(); // Role ID for the user (nullable)
            $table->integer('module_id')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('amount');
            $table->string('status');
            $table->string('payment_status')->nullable();
            $table->string('payment_order_id')->nullable();
            $table->string('payment_invoice_id')->nullable();
            $table->string('payment_international')->nullable();
            $table->string('amount_refunded')->nullable();
            $table->string('refund_status')->nullable();
            $table->string('captured')->nullable();
            $table->string('payment_description')->nullable();
            $table->string('card_id')->nullable();
            $table->string('bank')->nullable();
            $table->string('wallet')->nullable();
            $table->string('vpa')->nullable();
            $table->string('notes')->nullable();
            $table->string('fee')->nullable();
            $table->string('tax')->nullable();
            $table->string('delivery_date')->nullable();
            $table->string('delivery_status')->nullable();
            $table->longText('json_response');
            $table->timestamps();
            $table->string('date', 255)->nullable();
            $table->string('time', 255)->nullable();
            $table->string('ip', 255)->nullable();
            $table->string('browser', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
