<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up():void
    {
        Schema::create('goc_product', function (Blueprint $table) {
            $table->id('product_id'); // Primary key
            $table->string('product_key', 50)->nullable(); // Product key
            $table->string('prod_name', 255)->nullable(); // Product name
            $table->string('product_slug', 255)->nullable(); // Slug
            $table->longText('prod_description')->nullable(); // Product description
            $table->string('product_type', 20)->default('Simple'); // Product type (default: 'Simple')
            $table->string('category_id', 255)->nullable(); // Category ID
            $table->integer('brand_id')->default(0); // Brand ID (default: 0)
            $table->string('badge_id', 255)->nullable(); // Badge ID
            $table->string('intervention_id', 255)->nullable(); // Intervention ID
            $table->integer('hsn_sac_id')->default(0); // HSN/SAC ID (default: 0)
            $table->integer('safety_id')->default(0); // Safety ID (default: 0)
            $table->enum('text_input', ['Yes', 'No'])->default('No'); // Text input option (default: 'No')
            $table->string('color_id', 255)->nullable(); // Color ID
            $table->string('color_shape', 50)->default('Circle'); // Color shape (default: 'Circle')
            $table->string('size_id', 255)->nullable(); // Size ID
            $table->string('product_visibility', 30)->nullable(); // Product visibility
            $table->string('product_status', 30)->nullable(); // Product status
            $table->string('product_publish_date', 50)->nullable(); // Product publish date
            $table->string('product_mrp', 10)->nullable(); // MRP (Maximum Retail Price)
            $table->string('our_price', 10)->nullable(); // Our price
            $table->string('sale_price', 10)->nullable(); // Sale price
            $table->string('sale_start_date', 30)->nullable(); // Sale start date
            $table->string('sale_end_date', 30)->nullable(); // Sale end date
            $table->string('product_dimension', 30)->nullable(); // Product dimensions
            $table->string('shipping_dimension', 30)->nullable(); // Shipping dimensions
            $table->string('sku_code', 30)->nullable(); // SKU code
            $table->string('ean_code', 30)->nullable(); // EAN code
            $table->string('hsn_sac_code', 30)->nullable(); // HSN/SAC code
            $table->string('gtin_code', 30)->nullable(); // GTIN code
            $table->string('max_qty_order', 10)->nullable(); // Max quantity to order
            $table->enum('is_gift_message', ['Yes', 'No'])->default('No'); // Gift message option
            $table->enum('is_gift_wrap', ['Yes', 'No'])->default('No'); // Gift wrap option
            $table->enum('is_customization', ['Yes', 'No'])->default('No'); // Customization option
            $table->enum('is_return_allowed', ['Yes', 'No'])->default('No'); // Return allowed
            $table->string('page_title', 255)->nullable(); // Page title
            $table->text('meta_keywords')->nullable(); // Meta keywords
            $table->longText('meta_description')->nullable(); // Meta description
            $table->string('create_date', 30)->nullable(); // Creation date
            $table->string('create_time', 30)->nullable(); // Creation time
            $table->string('update_date', 30)->nullable(); // Update date
            $table->string('update_time', 30)->nullable(); // Update time
            $table->string('ip', 30)->nullable(); // IP address
            $table->string('browser', 30)->nullable(); // Browser details
        });
    }

    public function down():void
    {
        Schema::dropIfExists('goc_product');
    }
};
