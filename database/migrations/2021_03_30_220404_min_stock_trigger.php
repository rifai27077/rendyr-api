<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MinStockTrigger extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        DB::unprepared(
            "CREATE TRIGGER min_stock_trigger AFTER INSERT ON `sale_orders` FOR EACH ROW
                BEGIN
                    UPDATE `inventories` SET quantity = quantity - NEW.quantity WHERE product_material_id = NEW.product_material_id;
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
        DB::unprepared("DROP TRIGGER `min_stock_trigger`");
    }
}
