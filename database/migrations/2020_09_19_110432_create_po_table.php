<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('po', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('product_material_id');
            $table->integer('product_material_unit_id')->nullable();
            $table->integer('supplier_id')->nullable();
            $table->integer('expense_category_id')->default(2);
            $table->integer('payment_method_id')->default(0);

            //
            $table->dateTime('po_date');
            $table->integer('is_consignment')->default(0);
            $table->string('po_number');
            $table->decimal('quantity', 19, 2);
            $table->decimal('unit_price', 19, 2);
            $table->decimal('total_amount', 19, 2);
            $table->text('description')->nullable();
            $table->decimal('amount', 19, 2);
            $table->integer('is_percent');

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
        Schema::dropIfExists('po');
    }
}
