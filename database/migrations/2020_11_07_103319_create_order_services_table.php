<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_services', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('order_id');
            $table->integer('workstate_id');

            //
            $table->string('taker_name'); // nama pengambil
            $table->datetime('receive_time'); // waktu terima
            $table->string('receiver_name'); // nama penerima
            $table->string('phone'); // nama penerima
            $table->datetime('take_time')->nullable(); // waktu ambil
            $table->datetime('finish_time')->nullable(); // waktu selesai
            $table->string('workstate_name');

            $table->string('description')->default('');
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
        Schema::dropIfExists('order_services');
    }
}
