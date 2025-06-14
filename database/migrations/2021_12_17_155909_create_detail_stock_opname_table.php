<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailStockOpnameTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detail_stock_opname', function (Blueprint $table) {
            $table->id();
            $table->integer('outlet_id');
            $table->integer('stock_opname_id');
            $table->integer('product_material_id');
            $table->date('checking_date')->nullable();
            $table->integer('current_stock');
            $table->integer('checking_stock')->nullable();
            $table->integer('difference_stock')->nullable();
            $table->decimal('sale_price', 19, 2);
            $table->text('description')->nullable();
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
        Schema::dropIfExists('detail_stock_opname');
    }
}
