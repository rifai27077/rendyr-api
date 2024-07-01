<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            //
            $table->string('name');
            $table->text('address')->default('');
            $table->string('longitude')->default('');
            $table->string('latitude')->default('');
            $table->string('image')->default('dummy-img.png');
            $table->string('splash_screen')->default('');
            $table->text('description')->default('');
            $table->string('referal_code')->default('');
            $table->string('owner_referal_code')->default('');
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
        Schema::dropIfExists('companies');
    }
}
