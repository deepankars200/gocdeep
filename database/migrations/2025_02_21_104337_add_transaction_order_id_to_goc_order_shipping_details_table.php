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
        Schema::table('goc_order_shipping_details', function (Blueprint $table) {
            $table->string('transaction_order_id', 255)->nullable()->after('shipping_order_id'); // Change 'existing_column_name' to the column after which you want this to be placed.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_order_shipping_details', function (Blueprint $table) {
            $table->dropColumn('transaction_order_id');
        });
    }
};
