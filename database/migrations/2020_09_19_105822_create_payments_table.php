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
            $table->integer('payment_method_id')->default(1);
            $table->integer('customer_id');
            $table->integer('coupon_id');

            // EDC
            $table->integer('bank_id')->nullable();
            $table->string('card_type')->nullable();
            $table->string('card_number')->nullable();
            $table->string('struct_edc')->nullable();

            // 
            $table->string('payment_code');
            $table->string('payment_method_name');
            $table->string('customer_name');
            $table->bigInteger('total_amount');
            $table->bigInteger('final_amount');
            $table->bigInteger('coupon_amount')->default(0);
            $table->bigInteger('total_promo_amount')->default(0);
            $table->bigInteger('tax_amount')->default(0);
            $table->bigInteger('payment_amount');
            $table->bigInteger('change_amount');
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
