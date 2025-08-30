<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Copy data from the old column to the new column
        DB::statement('UPDATE goc_order SET item_id = product_id');

        Schema::table('goc_order', function (Blueprint $table) {
            // Drop the old column
            $table->dropColumn('product_id');

            // Add the new columns
            $table->string('item_type')->nullable()->after('module_id');
            $table->string('price')->nullable()->before('total_price');
            $table->string('transaction_id')->nullable()->after('total_price');
            $table->string('delivery_date')->nullable();
            $table->string('delivery_status')->nullable()->after('delivery_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_order', function (Blueprint $table) {
            // Add the original column
            $table->unsignedInteger('product_id')->nullable()->after('module_id');
        });

        // Copy data from the new column back to the old column
        DB::statement('UPDATE goc_order SET product_id = item_id');

        Schema::table('goc_order', function (Blueprint $table) {
            // Drop the renamed column
            $table->dropColumn('item_id');

            // Drop the newly added columns
            $table->dropColumn('item_type');
            $table->dropColumn('price');
            $table->dropColumn('transaction_id');
            $table->dropColumn('delivery_date');
            $table->dropColumn('delivery_status');
        });
    }
};
