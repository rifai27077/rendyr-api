<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_orders', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('invoice_id');
            $table->integer('customer_id');
            $table->integer('order_id');

            //
            $table->string('order_number')->default('');
            $table->string('invoice_number')->default('');
            $table->date('order_date');
            $table->date('invoice_date');
            $table->string('customer_name')->default('');
            $table->string('customer_address')->default('');
            $table->string('store_staff')->default('');
            $table->string('delivery_staff')->default('');
            $table->string('do_number')->default('');
            $table->text('remarks')->default('');
            $table->integer('status')->default(0);
            $table->integer('printed_count')->default(0);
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
        Schema::dropIfExists('delivery_orders');
    }
}
