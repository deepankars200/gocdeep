<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_order', function (Blueprint $table) {
            $table->id('order_id'); // Primary key
            $table->unsignedInteger('u_id'); // Foreign key for user
            $table->integer('role_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->integer('module_id')->nullable(); // `int(11) DEFAULT NULL`
            $table->unsignedInteger('product_id'); // Foreign key for product
            $table->integer('quantity'); // Quantity ordered
            $table->string('total_price', 10); // Total price
            $table->string('bulk_id', 15); // Bulk order ID
            $table->string('order_date', 30); // Order date
            $table->string('order_time', 30); // Order time
            $table->unsignedInteger('payment_method'); // Payment method ID
            $table->string('ship_address', 200); // Shipping address
            $table->enum('status', ['pending', 'processing', 'shipping', 'delivered', 'canceled']); // Order status
            $table->string('ip', 11); // IP address
            $table->string('browser', 11); // Browser details
            $table->string('discount', 10); // Discount amount
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_order');
    }
};
