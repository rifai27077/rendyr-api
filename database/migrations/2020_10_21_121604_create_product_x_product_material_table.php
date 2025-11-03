<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductXProductMaterialTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_x_product_material', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('product_id');
            $table->integer('product_material_id');

            //
            $table->decimal('quantity', 19, 3);
            $table->decimal('total_unit_price', 19, 2);
            $table->integer('product_material_unit_id')->nullable();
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
        Schema::dropIfExists('products_x_product_materials');
    }
}
