e<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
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
            $table->string('name');
            $table->string('profile_image')->default('dummy-img.png');
            $table->string('email')->default('test@email.com');
            $table->string('phone')->default('000011119999');
            $table->string('password')->default(Hash::make('password'));
            $table->string('absence_pin')->default('0000');
            $table->string('is_active')->default(0);
            $table->text('description')->default('');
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
