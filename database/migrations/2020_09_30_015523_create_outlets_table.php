<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutletsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outlets', function (Blueprint $table) {
            $table->id();

            // Foreign
            $table->integer('company_id');
            
            //Field 
            $table->string('name');
            $table->string('code', 3);
            $table->string('tax_name');
            $table->decimal('tax_amount');
            $table->integer('enable_tax');      // 1 or 0
            $table->text('address');
            $table->string('longitude');
            $table->string('latitude');
            $table->string('image');
            $table->string('splash_screen');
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
        Schema::dropIfExists('companies');
    }
}
