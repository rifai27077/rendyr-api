<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailSellingReturnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detail_selling_returns', function (Blueprint $table) {
            $table->id();
            $table->integer('selling_return_id');
            $table->integer('outlet_id');
            $table->integer('payment_id');
            $table->integer('payment_detail_id');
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
        Schema::dropIfExists('detail_selling_returns');
    }
}
