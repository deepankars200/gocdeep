<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->string('gst_company_name', 255)->after('total_price')->nullable(); // Add `gst` column
            $table->string('gst_number', 255)->after('total_price')->nullable(); // Add `gst` column
            $table->string('delivery_charges', 255)->after('total_price')->nullable(); // Add `gst` column
            $table->dropColumn('gst'); // Remove `bulk_id` column
        });
    }

    public function down()
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->string('gst')->after('total_price')->nullable(); // Rollback: Re-add `bulk_id` column
            $table->dropColumn('gst_number'); // Rollback: Remove `gst_number` column
            $table->dropColumn('gst_company_name'); // Rollback: Remove `gst_company_name` column
            $table->dropColumn('delivery_charges'); // Rollback: Remove `gst_company_name` column

        });
    }
};
