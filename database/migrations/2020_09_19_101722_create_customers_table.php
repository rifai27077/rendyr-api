<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id');
            $table->integer('customer_type_id')->nullable();

            //
            // $table->string('code');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 15);
            $table->text('address')->default('');
            $table->text('description')->default('');
            $table->integer('order')->default(0);
            $table->decimal('shopping_amount', 19, 2);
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
        Schema::dropIfExists('customers');
    }
}
