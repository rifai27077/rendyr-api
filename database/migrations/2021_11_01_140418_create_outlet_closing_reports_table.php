<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutletClosingReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outlet_closing_reports', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');

            //
            $table->dateTime('time_open');
            $table->dateTime('time_close');
            $table->decimal('starting_cash', 19, 2);
            $table->decimal('cash_debit', 19, 2);
            $table->decimal('cash_kredit', 19, 2);
            $table->decimal('cash_amount', 19, 2);
            $table->decimal('total_cash', 19, 2);
            $table->decimal('total_non_cash', 19, 2);
            $table->decimal('balance_amount', 19, 2);
            $table->decimal('total_selling_amount', 19, 2);
            $table->decimal('refund_amount', 19, 2);
            $table->decimal('paid_transaction_amount', 19, 2);
            $table->decimal('unpaid_transaction_amount', 19, 2);
            $table->integer('unpaid_order_count');
            $table->decimal('system_total_amount', 19, 2);
            $table->decimal('actual_total_amount', 19, 2);
            $table->decimal('difference', 19, 2);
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
        Schema::dropIfExists('outlet_closing_reports');
    }
}
