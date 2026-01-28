<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockJournalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_journals', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('product_material_id');
            $table->integer('product_material_unit_id')->nullable();
            $table->integer('source_ref');
            $table->integer('reference_id');
            $table->integer('order_detail_id')->nullable();

            //
            $table->decimal('quantity', 19, 3);
            $table->decimal('unit_price', 19, 2);
            $table->integer('in_out');
            $table->text('description')->nullable();
            $table->date('transaction_date');
            $table->decimal('current_stock', 19, 3);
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
        Schema::dropIfExists('stock_journals');
    }
}
