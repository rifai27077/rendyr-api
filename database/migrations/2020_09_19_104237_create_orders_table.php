<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('customer_type_id');
            $table->integer('customer_id');
            $table->integer('coupon_id');
            $table->integer('workstate_id');
            $table->integer('order_type_id');

            // 
            $table->string('code');
            $table->dateTime('transaction_date');
            $table->string('customer_type_name');
            $table->string('customer_name');
            $table->string('coupon_name');
            $table->bigInteger('total_amount');
            $table->bigInteger('final_amount');
            $table->bigInteger('coupon_amount')->default(0);
            $table->bigInteger('total_promo_amount')->default(0);
            $table->bigInteger('tax_amount')->default(0);
            $table->string('workstate_name');
            $table->string('order_type_name')->default('');
            $table->string('order_type_description')->default(''); // order type => ojek online dan bungkus

            $table->text('description')->default('');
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
        Schema::dropIfExists('orders');
    }
}
