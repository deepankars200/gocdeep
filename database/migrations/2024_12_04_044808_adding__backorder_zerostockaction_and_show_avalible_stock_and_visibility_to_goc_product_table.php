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
        Schema::table('goc_product', function (Blueprint $table) {
            $table->enum('back_order', ['Yes', 'No'])->nullable()->after('meta_description');
            $table->enum('zero_stock_action', ['Yes', 'No'])->nullable()->after('back_order');
            $table->enum('show_available_stock', ['Yes', 'No'])->nullable()->after('zero_stock_action');
            $table->integer('number_input')->nullable()->after('show_available_stock');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_product', function (Blueprint $table) {
            //
        });
    }
};
