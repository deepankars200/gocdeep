<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->unsignedBigInteger('shipping_order_id')->nullable()->after('transaction_order_id'); 
            $table->foreign('shipping_order_id')->references('shipping_order_id')->on('goc_order_shipping_details')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->dropForeign(['shipping_order_id']);
            $table->dropColumn('shipping_order_id');
        });
    }
};
