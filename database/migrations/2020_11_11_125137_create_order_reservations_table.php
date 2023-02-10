<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderReservationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_reservations', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('order_id');
            $table->integer('workstate_id');

            // reset
            $table->integer('reset_id')->default(0);

            //
            $table->string('workstate_name');
            $table->dateTime('reservation_date');
            $table->dateTime('reservation_end_date');
            $table->time('time_begin');
            $table->time('time_end');
            $table->string('customer_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('description');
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
        Schema::dropIfExists('order_reservations');
    }
}
