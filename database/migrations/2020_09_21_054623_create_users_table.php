<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('outlet_id')->nullable();

            //
            $table->integer('is_owner')->default(0);
            $table->string('name');
            $table->string('profile_image')->default('kasair/image/profile/default-profile.svg');
            $table->string('email');
            $table->string('phone');
            $table->string('password');
            $table->string('absence_pin')->default('000000');
            $table->string('is_active')->default(0);
            $table->text('description')->default('');
            $table->text('fcm_token')->default('');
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
        Schema::dropIfExists('users');
    }
}
