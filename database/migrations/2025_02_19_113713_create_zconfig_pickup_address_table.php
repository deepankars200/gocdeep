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
        Schema::create('zconfig_pickup_address', function (Blueprint $table) {
            $table->bigIncrements('pickup_id');
            $table->string('pickup_add_type', 255)->nullable();
            $table->string('pickup_add_type_option', 255)->nullable();
            $table->string('pcperson_name', 255)->nullable();
            $table->string('pcperson_number', 255)->nullable();
            $table->string('pcperson_email', 255)->nullable();
            $table->string('pcperson_alt_number', 255)->nullable();
            $table->text('pcmp_address')->nullable();
            $table->text('pcmp_landmark')->nullable();
            $table->string('pickup_pincode', 50)->nullable();
            $table->string('pickup_city', 100)->nullable();
            $table->string('pickup_state', 100)->nullable();
            $table->string('pickup_country', 100)->nullable();
            $table->string('pickup_add_date', 50)->nullable();
            $table->string('pickup_add_time', 50)->nullable();
            $table->string('pickup_update_date', 50)->nullable();
            $table->string('pickup_update_time', 50)->nullable();
            $table->enum('pickup_add_supplier', ['True', 'False'])->default('False');
            $table->string('pickup_supplier_name', 50)->nullable();
            $table->string('pickup_supplier_gstin', 50)->nullable();
            $table->enum('pickup_add_rto_add', ['True', 'False'])->default('False');
            $table->integer('pickup_rto_add_id')->nullable();
            $table->string('pickup_ip', 50)->nullable();
            $table->string('pickup_browser', 50)->nullable();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zconfig_pickup_address');
    }
};
