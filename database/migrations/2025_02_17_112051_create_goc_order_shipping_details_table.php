<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('goc_order_shipping_details', function (Blueprint $table) {
            // names are suggested by manojsir
            $table->id('shipping_order_id');
            $table->string('shiprocket_id', 255);
            $table->string('awb_number', 255);
            $table->string('pickup_partner_name', 255);
            $table->string('pickup_date_time',255);
            $table->string('date', 30)->nullable();
            $table->string('time', 30)->nullable();
            $table->string('ip', 30)->nullable();
            $table->string('browser', 30)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('goc_order_shipping_details');
    }
};
