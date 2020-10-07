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
                    UPDATE `inventories` SET quantity = quantity + NEW.quantity WHERE id = NEW.product_id;
                END
            "
        );

        DB::unprepared(
            "CREATE TRIGGER min_stock_trigger AFTER INSERT ON `order_details` FOR EACH ROW
                BEGIN
                    UPDATE `inventories` SET quantity = quantity - NEW.quantity WHERE id = NEW.product_id;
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
