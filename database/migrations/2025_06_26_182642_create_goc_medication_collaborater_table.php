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
        Schema::create('goc_medication_collaborater', function (Blueprint $table) {
            $table->id('mdc_id');
            $table->integer('mdc_md_id'); //health record id
            $table->integer('mdc_collaborater_id')->nullable();
            $table->boolean('mdc_is_accepted')->default(false);
            $table->enum('mdc_acceptance_status', ['Pending', 'Approved', 'Rejected'])
                ->default('Pending');
            $table->integer('u_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->string('date', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('time', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('ip', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('browser', 255)->nullable(); // `varchar(255) DEFAULT NULL`
            $table->string('create_date', 30)->nullable();
            $table->string('update_date', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_medication_collaborater');
    }
};
