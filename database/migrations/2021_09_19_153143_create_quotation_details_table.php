<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotation_details', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('quotation_id');
            $table->integer('product_id');
            // $table->integer('product_status_id');
            $table->integer('product_variance_id')->default(0);
            $table->string('product_variance_name');

            //
            $table->string('product_name');
            $table->decimal('quantity', 19, 2);
            $table->decimal('unit_amount', 19, 2);
            $table->decimal('amount', 19, 2);
            $table->integer('product_variance_amount');
            $table->decimal('discount_amount', 19, 2)->default(0);
            $table->decimal('total_amount', 19, 2);
            $table->decimal('tax_amount', 19, 2);
            $table->decimal('final_amount', 19, 2);
            $table->string('item_notes');
            $table->integer('discount_percentage');
            // reset
            $table->integer('reset_id')->default(0);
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
        Schema::dropIfExists('quotation_details');
    }
}
