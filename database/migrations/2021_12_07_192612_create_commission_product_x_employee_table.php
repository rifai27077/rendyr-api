<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionXProductXEmployeeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('commission_x_product_x_employee', function (Blueprint $table) {
            $table->id();

            // foreign
            $table->integer('commission_id');
            $table->integer('product_id');
            $table->integer('employee_id');

            //
            $table->string('commission_name');
            $table->decimal('commission_amount', 19, 2);
            $table->text('description')->default('');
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
        Schema::dropIfExists('commission_x_product_x_employee');
    }
}
