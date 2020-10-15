<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('order_id');
            $table->integer('payment_method_id');
            $table->integer('customer_id');
            $table->integer('coupon_id');

            // 
            $table->string('code');
            $table->string('payment_method_name');
            $table->string('customer_name');
            $table->decimal('total_amount');
            $table->decimal('coupon_amount');
            $table->decimal('payment_amount');
            $table->decimal('change_amount');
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
        Schema::dropIfExists('payments');
    }
}
