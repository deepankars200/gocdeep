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
        Schema::create('goc_event_host_review_rating', function (Blueprint $table) {
            $table->id('ehr_id');
            $table->integer('u_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->integer('event_id')->nullable();
            $table->integer('host_id')->nullable();
            $table->string('ehr_rating', 100)->nullable();
            $table->longText('ehr_msg')->nullable();
            $table->string('create_date', 30)->nullable();
            $table->string('update_date', 30)->nullable();
            $table->string('ehr_ip', 30)->nullable();
            $table->string('ehr_browser', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_host_review_rating');
    }
};
