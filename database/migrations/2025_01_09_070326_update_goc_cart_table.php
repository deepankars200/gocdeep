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
        DB::statement('UPDATE goc_cart SET item_id = product_id');

        Schema::table('goc_cart', function (Blueprint $table) {
            // Drop the old column
            $table->dropColumn('product_id');
            $table->dropColumn('price');

            // Add the new columns
            $table->string('item_type')->nullable()->after('item_id');
            $table->integer('module_id')->nullable()->after('user_id'); // `int(11) DEFAULT NULL
            $table->integer('role_id')->nullable()->after('user_id'); // `int(11) DEFAULT NULL`
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goc_cart', function (Blueprint $table) {
            // Add the original column
            $table->unsignedInteger('product_id')->nullable();
            $table->string('price', 10)->nullable(false); // `varchar(10) NOT NULL`

        });

        // Copy data from the new column back to the old column
        DB::statement('UPDATE goc_cart SET product_id = item_id');

        Schema::table('goc_before', function (Blueprint $table) {
            // Drop the renamed column
            $table->dropColumn('item_id');

            // Drop the newly added columns
            $table->dropColumn('item_type');
            $table->dropColumn('role_id');
            $table->dropColumn('module_id');
        });
    }
};
