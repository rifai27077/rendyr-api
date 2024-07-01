<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_deliveries', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('order_id');
            $table->integer('customer_id')->nullable()->index('customer_id');
            $table->integer('agent_id')->nullable();
            $table->integer('vehicle_id')->nullable();
            $table->integer('workstate_id');

            //
            $table->string('agent_name')->nullable();
            $table->string('vehicle_name')->nullable();
            $table->string('workstate_name');
            $table->datetime('delivery_date');

            // Penambahan 2020-11-07
            $table->string('recipient_name'); // nama penerima
            $table->string('postal_fee'); //ongkos kirim
            $table->string('address'); //alamat
            $table->string('phone'); //telepon
            $table->string('city'); //kota            
            $table->string('no_shipping'); //no pengiriman

            // reset
            $table->integer('reset_id')->default(0);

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
        Schema::dropIfExists('order_deliveries');
    }
}
