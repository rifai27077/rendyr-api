<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('order_id');
            $table->integer('product_id');
            $table->integer('product_status_id');
            $table->integer('promo_id');
            $table->integer('product_variance_id')->default(0);
            $table->integer('online_reseller_id')->default(0);
            $table->text('employees_id')->default('[]');

            //
            $table->integer('is_employee_commission')->default(0);
            $table->integer('is_commission_percent')->default(0);
            $table->decimal('commission_amount', 19, 2)->default(0);
            $table->integer('allow_quote_price')->default(0);
            $table->integer('allow_quote_quantity')->default(0);
            $table->string('product_name');
            $table->decimal('quantity', 19, 2);
            $table->decimal('base_amount', 19, 2);
            $table->decimal('unit_amount', 19, 2);
            $table->decimal('default_amount', 19, 2);
            $table->decimal('amount', 19, 2);
            $table->integer('product_variance_amount');
            $table->decimal('promo_amount', 19, 2)->default(0);
            $table->decimal('promo_percentage_amount', 8, 2)->default(0);
            $table->decimal('total_amount', 19, 2);
            $table->decimal('tax_amount', 19, 2);
            $table->decimal('coupon_amount', 19, 2);
            $table->decimal('referal_discount_amount', 19, 2)->default(0);
            $table->decimal('membership_discount_amount', 19, 2)->default(0);
            $table->decimal('final_amount', 19, 2);
            $table->decimal('final_amount_after_quote', 19, 2);
            $table->integer('is_quote')->default(0);
            $table->string('item_notes');
            // for sales order & quotation
            $table->integer('discount_percentage');
            $table->decimal('discount_amount', 19, 2)->default(0);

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
        Schema::dropIfExists('order_details');
    }
}
