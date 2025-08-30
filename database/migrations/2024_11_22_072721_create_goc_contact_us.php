<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up(): void
    {
        Schema::create('goc_contact_us', function (Blueprint $table) {
            $table->id('contact_id'); // `int(10) NOT NULL`
            $table->string('contact_name', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('contact_email', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('contact_phone', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->longText('contact_comment')->nullable(); // `longtext DEFAULT NULL`
            $table->string('contact_date', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('contact_time', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('contact_ip', 30)->nullable(); // `varchar(30) DEFAULT NULL`
            $table->string('contact_browser', 30)->nullable(); // `varchar(30) DEFAULT NULL`

        });
    }

    /**
     * Reverse the migrations.
     *
     */
    public function down(): void
    {
        Schema::dropIfExists('goc_contact_us');
    }
};
