<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExchangeReturnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exchange_returns', function (Blueprint $table) {
            $table->id();
            $table->integer('outlet_id');
            $table->integer('selling_return_id');
            $table->integer('detail_selling_return_id');
            // $table->integer('payment_id');
            // $table->integer('payment_detail_id');
            $table->integer('product_id');
            $table->integer('quantity');
            $table->integer('amount');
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
        Schema::dropIfExists('exchange_returns');
    }
}
