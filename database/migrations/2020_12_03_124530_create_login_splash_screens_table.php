<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoginSplashScreensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('login_splash_screens', function (Blueprint $table) {
            $table->id();

            //
            $table->string('name');
            $table->integer('is_selected')->default(0);
            $table->integer('is_selected_register_page')->default(0);
            $table->string('description')->default('');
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
        Schema::dropIfExists('login_splash_screens');
    }
}
