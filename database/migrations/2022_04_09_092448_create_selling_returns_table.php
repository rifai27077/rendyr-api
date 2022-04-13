<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellingReturnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('selling_returns', function (Blueprint $table) {
            $table->id();
            $table->integer('parent_selling_id');
            $table->integer('outlet_id');
            $table->integer('payment_id');
            $table->integer('payment_detail_id');
            $table->integer('product_id');
            $table->integer('quantity');
            $table->date('return_date');
            $table->integer('return_reason_type');
            $table->text('notes')->nullable();
            $table->integer('return_solution_type');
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
        Schema::dropIfExists('selling_returns');
    }
}
