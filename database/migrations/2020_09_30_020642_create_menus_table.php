<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();

            // foreign
            $table->integer('menu_group_id')->default(0);

            //
            $table->string('name');
            $table->text('description')->default('');
            $table->integer('menu_type_id');
            $table->integer('is_disabled_when_expired')->default(1);
            $table->string('navigation_to');
            $table->string('icon_url');
            $table->string('android_icon');
            $table->string('shortcut_icon')->nullable();
            $table->integer('order');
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
        Schema::dropIfExists('menus');
    }

}
