<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billings', function (Blueprint $table) {
            $dateEnd = date('Y-m-d', strtotime(date('Y-m-d') . ' + 24 hours'));

            $table->id();

            // Foreign
            $table->integer('company_id');
            $table->integer('outlet_id');
            $table->integer('subscription_package_id');
            $table->integer('workstate_id');

            // referal discount
            $table->integer('is_referal_discount')->default(0);
            $table->integer('referal_owner_company_id')->nullable();
            $table->decimal('tax_amount', 19, 2);
            //
            $table->string('outlet_name');
            $table->string('proof_of_payment')->default('');
            $table->string('subscription_package_name');
            $table->integer('subscription_package_duration');
            $table->integer('subscription_package_price');
            $table->string('workstate_name');
            $table->string('billing_image')->nullable();
            
            // xendit payment code
            $table->string('code',255)->nullable();
            
            // end date payment 
            $table->date('end_date')->nullable();
            
            $table->text('qris_encode')->nullable();
            
            // Tanggal Kirim bukti transfer
            $table->string('invoice_id')->nullable();
            $table->string('xendit_invoice_id')->nullable();
            $table->dateTime('confirmed_at');
            // Tanggal Konfirmasi Oleh Vendor
            $table->dateTime('approved_at');
            // data from response xendit
            $table->dateTime('paid_at');
            $table->string('payment_method');
            $table->string('payment_bank');
            $table->string('payment_channel');
            $table->integer('adjusted_received_amount');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('billings');
    }
}
