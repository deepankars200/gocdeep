<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_subscription_newsletter', function (Blueprint $table) {
            $table->id('news_scriber_id'); // Auto-incrementing primary key

            $table->string('news_email', 255)->nullable();
            $table->string('news_type', 50)->nullable();
            $table->enum('news_status', ['subscribed', 'unsubscribed'])->default('subscribed');
            $table->string('news_source', 255)->nullable();
            $table->string('news_date', 50)->nullable();
            $table->string('news_time', 50)->nullable();
            $table->string('news_ip', 50)->nullable();
            $table->string('news_browser', 50)->nullable();
        });
    }


    public function down():void
    {
        Schema::dropIfExists('goc_subscription_newsletter');
    }
};
