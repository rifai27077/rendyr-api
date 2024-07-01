<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subscription_packages', function (Blueprint $table) {
            $table->id();

            //  Foreign
            $table->integer('uom_id')->default('6');

            //
            $table->string('name');
            $table->decimal('price', 19, 2);
            $table->decimal('price_before', 19, 2);
            $table->integer('duration');
            $table->integer('days');
            $table->longtext('feature');
            $table->text('description');
            $table->integer('is_bonus')->default(0);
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
        Schema::dropIfExists('subscription_packages');
    }
}
