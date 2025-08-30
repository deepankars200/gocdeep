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
        Schema::create('z_config_city', function (Blueprint $table) {
            $table->id('loc_id'); 
            $table->string('loc_name', 255)->nullable();
            $table->integer('loc_zone_id')->nullable();
            $table->integer('parent_state_id')->default(0);
            $table->integer('parent_country_id')->default(0);
            $table->integer('parent_id')->default(0);
            $table->string('country_code', 50)->nullable();
            $table->string('iso_code', 100)->nullable();
            $table->string('number_length', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('z_config_city');
    }
};
