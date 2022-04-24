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
            $table->integer('outlet_id');
            $table->date('return_date');
            $table->integer('return_amount');
            $table->integer('return_quantity');
            $table->integer('return_reason_type');
            $table->text('notes')->nullable();
            $table->integer('return_solution_type');
            $table->integer('is_return_to_stock')->default(0);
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
