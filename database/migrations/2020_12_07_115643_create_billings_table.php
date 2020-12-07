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
            $table->id();

            // Foreign
            $table->integer('company_id');
            $table->integer('outlet_id');
            $table->integer('subscription_package_id');
            $table->integer('workstate_id');
            
            // 
            $table->integer('outlet_name');
            $table->string('subscription_package_name');
            $table->integer('subscription_package_duration');
            $table->integer('subscription_package_price');
            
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
