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
        Schema::table('goc_order', function (Blueprint $table) {
            $table->string('order_return_reason', 255)->nullable()->after('reject_response_msg');
            $table->longText('order_return_reason_desc')->nullable()->after('order_return_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->dropColumn('order_return_reason','order_return_reason_desc');
        });
    }
};
