<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->string('gst', 255)->after('total_price')->nullable(); // Add `gst` column
            $table->dropColumn('bulk_id'); // Remove `bulk_id` column
        });
    }

    public function down()
    {
        Schema::table('goc_order', function (Blueprint $table) {
            $table->dropColumn('gst'); // Rollback: Remove `gst` column
            $table->unsignedBigInteger('bulk_id')->nullable(); // Rollback: Re-add `bulk_id` column
        });
    }
};
