<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockOpnameTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_opname', function (Blueprint $table) {
            $table->id();
            $table->integer('outlet_id');
            $table->integer('employee_id');
            $table->dateTime('checking_date')->nullable();
            $table->integer('status')->default(0);
            $table->integer('is_product_or_material')->default(1); 
                //  1 = material
                //  0 = product
            // $table->integer('loss_quantity')->nullable();
            // $table->decimal('loss_amount',19, 2);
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
        Schema::dropIfExists('stock_opname');
    }
}
