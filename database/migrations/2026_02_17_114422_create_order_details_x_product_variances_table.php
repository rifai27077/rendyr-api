<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderDetailsXProductVariancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_details_x_product_variances', function (Blueprint $table) {
            $table->id();
            $table->integer('order_detail_id');
            $table->integer('product_variance_id');
            $table->integer('product_id');
            $table->integer('amount');
            $table->decimal('additional_price', 19, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_details_x_product_variances');
    }
}