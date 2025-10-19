<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductMaterialUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_material_units', function (Blueprint $table) {
            $table->id();
            $table->integer('outlet_id');
            $table->integer('product_material_id');
            $table->integer('uom_id');
            $table->integer('is_smaller')->default(0);
            $table->decimal('unit_price', 19, 2);
            $table->decimal('conversion_value', 19, 6)->default(0);
            $table->decimal('converted_stock', 19, 6)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_material_units');
    }
}
