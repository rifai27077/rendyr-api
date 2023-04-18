<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCouponsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');

            //
            $table->string('name');
            $table->decimal('max_amount', 19, 2)->default(0);
            $table->decimal('amount', 19, 2);
            $table->integer('is_percent');
            $table->text('description')->default('');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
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
        Schema::dropIfExists('coupons');
    }
}
