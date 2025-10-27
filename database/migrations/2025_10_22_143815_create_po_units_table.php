<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePoUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('po_units', function (Blueprint $table) {
            $table->id();
            $table->integer('po_id');
            $table->integer('product_material_unit_id');
            $table->decimal('unit_price', 19, 2);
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
        Schema::dropIfExists('po_units');
    }
}
