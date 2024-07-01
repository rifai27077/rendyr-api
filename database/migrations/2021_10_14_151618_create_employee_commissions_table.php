<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeCommissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_commissions', function (Blueprint $table) {
            $table->id();
            $table->integer('outlet_id');
            $table->integer('user_id');
            $table->integer('order_detail_id');
            $table->decimal('fee_amount', 19, 2);
            $table->decimal('claim_amount', 19, 2);
            $table->decimal('saldo', 19, 2);
            $table->integer('order_workstate_id');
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
        Schema::dropIfExists('employee_commissions');
    }
}
