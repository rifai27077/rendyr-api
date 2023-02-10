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
            $table->integer('user_id')->nullable();

            // EDC
            $table->integer('bank_id')->nullable();
            $table->string('card_type')->nullable();
            $table->string('card_number')->nullable();
            $table->string('struct_edc')->nullable();

            // E-Wallet
            $table->integer('e_wallet_id')->nullable();

            //
            $table->string('payment_code');
            $table->string('payment_method_name');
            $table->string('user_name')->nullable();
            $table->string('customer_name');
            $table->decimal('total_amount', 19, 2);
            $table->decimal('final_amount', 19, 2);
            $table->decimal('final_amount_after_quote', 19, 2);
            $table->integer('is_quote')->default(0);
            $table->decimal('coupon_amount', 19, 2)->default(0);
            $table->decimal('total_promo_amount', 19, 2)->default(0);
            $table->decimal('membership_discount_amount', 19, 2)->default(0);
            $table->decimal('tax_amount', 19, 2)->default(0);
            $table->decimal('payment_amount', 19, 2);
            $table->decimal('change_amount', 19, 2);
            $table->text('description')->nullable();
            $table->integer('is_void')->default(0);

            // reset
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
        Schema::dropIfExists('payments');
    }
}
