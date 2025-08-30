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
        Schema::create('z_hsn_sac_config', function (Blueprint $table) {
            $table->id('hsn_sac_id');
            $table->string('hsn_sac_code', 250)->nullable();
            $table->string('hsn_sac_tax', 250)->nullable();
            $table->text('hsn_sac_description')->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('Yes');
            $table->string('hsn_sac_status', 250)->nullable();
            $table->string('hsn_sac_publish_date', 50)->nullable();
            $table->string('date', 30)->nullable();
            $table->string('time', 30)->nullable();
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('z_hsn_sac_config');
    }
};
