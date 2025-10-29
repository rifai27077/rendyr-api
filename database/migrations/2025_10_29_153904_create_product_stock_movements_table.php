<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductStockMovementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('outlet_id')->index();
            $table->unsignedBigInteger('product_id')->index();
            $table->decimal('quantity', 19, 3); // positif untuk in, negatif untuk out
            $table->string('type', 50); // make_stock, sale, adjust, return, dll
            $table->unsignedBigInteger('reference_id')->nullable(); // id transaksi terkait
            $table->string('reference_table')->nullable(); // nama tabel referensi
            $table->text('description')->nullable();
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
        Schema::dropIfExists('product_stock_movements');
    }
}
