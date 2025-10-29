<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('product_category_id');
            $table->integer('promo_id')->nullable();
            $table->integer('selling_type_id');
            $table->integer('is_bundle');

            //
            $table->string('code');
            $table->string('image');
            $table->string('name');
            $table->integer('is_sales');
            $table->integer('uom_id');
            $table->string('uom_name');
            $table->string('brand_name')->nullable();
            $table->integer('maintain_stock')->default(1);
            $table->integer('allow_quote_price')->default(0);
            $table->integer('allow_quote_quantity')->default(0);
            $table->integer('is_service')->default(0);
            $table->integer('is_retail')->default(0);
            $table->integer('is_automatic_stock')->default(1);
            $table->integer('rate')->default(0);
            $table->decimal('sales_price', 19, 2);
            $table->integer('room_type')->default(1);
            $table->text('description')->default('');
            $table->integer('reset_id')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
