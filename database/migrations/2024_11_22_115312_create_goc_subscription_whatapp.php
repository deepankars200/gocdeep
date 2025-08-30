<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up():void
    {
        Schema::create('goc_subscription_whatapp', function (Blueprint $table) {
            $table->id('wa_scriber_id'); // Auto-incrementing primary key

            $table->string('wa_country_code', 10)->nullable();
            $table->string('wa_mobile_number', 255)->nullable();
            $table->string('wa_type', 50)->nullable();
            $table->enum('wa_status', ['subscribed', 'unsubscribed'])->default('subscribed');
            $table->string('wa_source', 255)->nullable();
            $table->string('wa_date', 50)->nullable();
            $table->string('wa_time', 50)->nullable();
            $table->string('wa_ip', 50)->nullable();
            $table->string('wa_browser', 50)->nullable();
        });
    }


    public function down():void
    {
        Schema::dropIfExists('goc_subscription_whatapp');
    }
};
