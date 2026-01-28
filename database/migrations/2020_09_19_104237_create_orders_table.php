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
            $table->integer('customer_type_id')->nullable();
            $table->integer('customer_id');
            $table->integer('membership_type_id')
                ->nullable()
                ->index('membership_type_id');
            $table->integer('user_id')->nullable();
            $table->integer('coupon_id');
            $table->integer('workstate_id');
            $table->integer('order_type_id');
            $table->integer('ojek_id')->nullable();
            $table->integer('quotation_id')->nullable(); // for sales order
            $table->integer('payment_method_id')->nullable();
            $table->integer('employee_id')->nullable();

            //
            $table->string('payment_method_name')->nullable();
            $table->string('code');
            $table->integer('number')->nullable();
            $table->dateTime('transaction_date');
            $table->date('due_date')->nullable();
            $table->string('user_name')->nullable();
            $table->integer('is_customer_member')->default(0);
            $table->string('customer_type_name');
            $table->string('customer_name');
            $table->string('customer_address')->nullable(); // for sales order            
            $table->string('coupon_name');
            $table->decimal('total_amount', 19, 2);
            $table->decimal('final_amount', 19, 2);
            $table->decimal('final_amount_after_quote', 19, 2);
            $table->integer('is_quote')->default(0);
            $table->decimal('coupon_amount', 19, 2)->default(0);
            $table->decimal('referal_discount_amount', 19, 2)->default(0);
            $table->decimal('total_promo_amount', 19, 2)->default(0);
            $table->decimal('membership_discount_amount', 19, 2)->default(0);
            $table->decimal('tax_amount', 19, 2)->default(0);
            $table->decimal('tax_percentage', 19, 2)->default(0);
            $table->string('workstate_name');
            $table->string('order_type_name')->default('');
            $table->string('order_type_description')->default(''); // order type => ojek online dan bungkus
            // for sales order
            $table->integer('source_input')->nullable();
            $table->string('surcharge_name')->default('');
            $table->decimal('surcharge_amount', 19, 2)->default(0);
            $table->decimal('shipping_fee', 19, 2)->default(0);
            $table->decimal('total_discount_amount', 19, 2)->default(0);

            $table->text('description')->default('');
            $table->string('checkout_uuid')->nullable();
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
        Schema::dropIfExists('orders');
    }
}
