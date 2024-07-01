<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaleOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sale_orders', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('product_material_id');
            $table->integer('customer_id')->nullable();

            //
            $table->date('so_date');
            $table->string('so_number');
            $table->decimal('quantity', 19, 2);
            $table->decimal('unit_price', 19, 2);
            $table->decimal('total_amount', 19, 2);
            $table->text('description')->nullable();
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
        Schema::dropIfExists('sale_orders');
    }
}
