<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCashFlowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cash_flows', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('expense_category_id')->default(1);

            //
            $table->string('name');
            $table->text('description')->default('');
            $table->integer('is_debit');
            $table->decimal('amount', 19, 2);
            $table->decimal('account_balance', 19, 2);
            $table->dateTime('transaction_date');
            $table->string('image')->default('kasair/image/cashflow/default-img.svg');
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
        Schema::dropIfExists('cash_flow');
    }
}
