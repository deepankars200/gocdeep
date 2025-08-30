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
        Schema::create('z_common_config', function (Blueprint $table) {
            $table->id('cc_id'); // Primary key
            $table->string('cc_source', 255)->nullable(); // Nullable string column
            $table->integer('cc_limit')->nullable(); // Nullable integer column
            // Add any additional columns as needed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('z_common_config'); // Drop the table if it exists
    }
};