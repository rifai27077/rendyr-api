<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyReferalHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_referal_histories', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->integer('outlet_member_id')->nullable();
            $table->dateTime('used_date');
            $table->dateTime('claimed_at')->nullable();
            $table->decimal('fee', 19, 2);
            $table->decimal('total_fee', 19, 2);
            $table->integer('is_out')->default(0);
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
        Schema::dropIfExists('company_referal_histories');
    }
}
