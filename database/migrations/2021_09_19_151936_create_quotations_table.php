<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('customer_type_id')->nullable();
            $table->integer('customer_id');
            // $table->integer('workstate_id');
            // $table->integer('order_type_id');
            $table->integer('payment_method_id')->nullable();

            //
            $table->string('payment_method_name')->nullable();
            $table->string('code');
            $table->dateTime('transaction_date');
            $table->string('customer_type_name');
            $table->string('customer_name');
            $table->string('customer_address', 512);
            $table->decimal('total_amount', 19, 2);
            $table->decimal('final_amount', 19, 2);
            $table->decimal('tax_amount', 19, 2)->default(0);
            $table->decimal('total_discount_amount', 19, 2)->default(0);
            $table->decimal('freight', 19, 2)->default(0);
            $table->integer('tax_percentage');
            $table->string('surcharge_name')->default('');
            $table->decimal('surcharge_amount', 19, 2)->default(0);
            $table->decimal('shipping_payment', 19, 2)->default(0);
            $table->integer('status_id')->default(0);
            // $table->decimal('membership_discount_amount', 19, 2)->default(0);
            // $table->string('workstate_name');
            // $table->string('order_type_name')->default('');
            // $table->string('order_type_description')->default(''); // order type => ojek online dan bungkus
            $table->text('description')->default('');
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
        Schema::dropIfExists('quotations');
    }
}
