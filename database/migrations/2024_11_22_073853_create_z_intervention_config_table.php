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
        Schema::create('z_intervention_config', function (Blueprint $table) {
            $table->id('intervention_id'); 
            $table->string('intervention_name', 250)->nullable();
            $table->string('intervention_slug', 250)->nullable();
            $table->text('intervention_description')->nullable();
            $table->string('intervention_thumbnail', 110)->nullable();
            $table->enum('is_visible', ['Yes', 'No'])->default('Yes');
            $table->string('intervention_status', 250)->nullable();
            $table->string('intervention_publish_date', 50)->nullable();
            $table->string('intervention_page_title', 250)->nullable();
            $table->text('intervention_meta_keywords')->nullable();
            $table->text('intervention_meta_desc')->nullable();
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
        Schema::dropIfExists('z_intervention_config');
    }
};
