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
            $table->integer('outlet_id')->index('outlet_id');
            $table->integer('order_id')->nullable()->index('order_id');
            $table->integer('workstate_id')->index('workstate_id');
            $table->integer('user_id')->nullable()->index('user_id');
            $table->integer('customer_id')->nullable()->index('customer_id');
            $table->integer('vehicle_id')->nullable()->index('vehicle_id');
            $table->string('customer_name');
            $table->string('customer_phone', 15);
            $table->text('customer_address');
            $table->dateTime('pickup_date');
            $table->string('vehicle_name')->nullable();
            $table->string('user_name')->nullable();
            $table->string('image')->nullable();
            $table->integer('item_type_id')->index('item_type_id');
            $table->text('description');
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
        Schema::dropIfExists('pickup_orders');
    }
}
