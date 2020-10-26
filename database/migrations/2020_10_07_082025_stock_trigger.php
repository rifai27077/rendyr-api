<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class StockTrigger extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        DB::unprepared(
            "CREATE TRIGGER add_stock_trigger AFTER INSERT ON `po` FOR EACH ROW
                BEGIN
                    UPDATE `inventories` SET quantity = quantity + NEW.quantity WHERE product_material_id = NEW.product_material_id;
                END
            "
        );

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB:unprepared("DROP TRIGGER `add_stock_trigger`,`min_stock_trigger`");
    }
}
