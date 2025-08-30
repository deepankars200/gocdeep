<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_product_variant', function (Blueprint $table) {
            $table->id('variant_id'); // Primary key
            $table->integer('product_id'); // Foreign key to goc_product
            $table->string('variant_type', 50)->nullable(); // Type of the variant (e.g., color, size)
            $table->string('variant_title', 255)->nullable(); // Title of the variant
            $table->text('variant_entities')->nullable(); // JSON or serialized entities describing the variant
            $table->string('date', 30)->nullable(); // Date the variant was created
            $table->string('time', 30)->nullable(); // Time the variant was created
            $table->string('ip', 30)->nullable(); // IP address of the user
            $table->string('browser', 30)->nullable(); // Browser details of the user
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_product_variant');
    }
};
