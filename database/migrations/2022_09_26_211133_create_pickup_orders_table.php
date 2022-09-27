<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePickupOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pickup_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('outlet_id');
            $table->integer('order_id');
            $table->integer('workstate_id');
            $table->integer('user_id');
            $table->integer('customer_id');
            $table->string('customer_phone', 15);
            $table->text('customer_address');
            $table->dateTime('pickup_date');
            $table->string('user_name');
            $table->string('image');
            $table->integer('item_type');
            $table->text('description');            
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
        Schema::dropIfExists('pickup_orders');
    }
}
