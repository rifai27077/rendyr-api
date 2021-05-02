<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketingFeeHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marketing_fee_histories', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('marketing_partner_id');

            //
            $table->date('date');
            $table->string('marketing_partner_name')->default('');
            $table->decimal('fee_amount', 19, 2);
            $table->decimal('claim_amount', 19, 2);
            $table->decimal('saldo', 19, 2);
            $table->text('notes')->default('');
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
        Schema::dropIfExists('marketing_fee_histories');
    }
}
