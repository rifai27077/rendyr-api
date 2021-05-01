<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketingReferalCodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('marketing_referal_codes', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('marketing_partner_id');

            //
            $table->string('marketing_partner_name')->default('');
            $table->integer('referal_code');
            $table->decimal('customer_discount', 19, 2);
            $table->decimal('marketing_cashback', 19, 2);
            $table->decimal('marketing_fee_saldo', 19, 2);
            $table->integer('marketing_cashback_type'); // 1 = percentage, 2 = nominal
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
        Schema::dropIfExists('marketing_referal_codes');
    }
}
