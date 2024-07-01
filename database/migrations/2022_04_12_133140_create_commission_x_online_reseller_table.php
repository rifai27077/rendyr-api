<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionXOnlineResellerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('commission_x_online_reseller', function (Blueprint $table) {
            $table->id();

            // foreign
            $table->integer('outlet_id');
            $table->integer('commission_id');
            $table->integer('online_reseller_id');

            //
            $table->string('commission_name');
            $table->integer('is_percent')->default(0);
            $table->decimal('commission_amount', 19, 2);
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
        Schema::dropIfExists('commission_x_online_reseller');
    }
}
