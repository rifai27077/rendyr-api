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
            $table->integer('staff_id');

            //
            $table->string('staff_name');
            $table->dateTime('time_open');
            $table->dateTime('time_close')->nullable();
            $table->decimal('starting_cash', 19, 2);
            $table->decimal('cash_flow_debit', 19, 2)->nullable();
            $table->decimal('cash_flow_kredit', 19, 2)->nullable();
            $table->decimal('cash_flow_balance', 19, 2)->nullable();
            $table->decimal('total_cash_selling', 19, 2)->nullable();
            $table->decimal('total_non_cash_selling', 19, 2)->nullable();
            $table->decimal('total_cash_balance', 19, 2)->nullable();
            $table->decimal('total_balance', 19, 2)->nullable();
            $table->decimal('total_selling_amount', 19, 2)->nullable();
            $table->decimal('refund_amount', 19, 2)->nullable();
            $table->integer('paid_transaction_count')->nullable();
            $table->integer('unpaid_transaction_count')->nullable();
            $table->decimal('unpaid_order_amount', 19, 2)->nullable();
            $table->integer('void_count')->nullable();
            $table->decimal('system_total_amount', 19, 2)->nullable();
            $table->decimal('actual_total_amount', 19, 2)->nullable();
            $table->decimal('difference', 19, 2)->nullable();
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
