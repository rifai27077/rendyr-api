<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\CustomerType;
use App\Models\OrderType;
use App\Models\Workstate;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Order::truncate();

        // Seed Table
        $data = new Order;
        $data->outlet_id = 2;
        $data->customer_type_id = 1;
        $data->customer_id = 2;
        $data->coupon_id = 1;
        $data->workstate_id = 2;
        $data->order_type_id = 2;
        $data->code = 'ABCD';
        $data->transaction_date = date("Y-m-d H:i:s");
        $data->customer_type_name = CustomerType::whereId(1)->first()->name;
        $data->customer_name = Customer::whereId(2)->first()->name;
        $data->coupon_name = Coupon::whereId(1)->first()->name;
        $data->coupon_amount = Coupon::whereId(1)->first()->amount;
        $data->workstate_name = Workstate::whereId(2)->first()->name;
        $data->order_type_name = OrderType::whereId(2)->first()->name;
        $data->save();

        $data = new Order;
        $data->outlet_id = 2;
        $data->customer_type_id = 1;
        $data->customer_id = 2;
        $data->coupon_id = 2;
        $data->workstate_id = 2;
        $data->order_type_id = 2;
        $data->code = 'ABCD';
        $data->transaction_date = date("Y-m-d H:i:s");
        $data->customer_type_name = CustomerType::whereId(1)->first()->name;
        $data->customer_name = Customer::whereId(2)->first()->name;
        $data->coupon_name = Coupon::whereId(2)->first()->name;
        $data->coupon_amount = Coupon::whereId(2)->first()->amount;
        $data->workstate_name = Workstate::whereId(2)->first()->name;
        $data->order_type_name = OrderType::whereId(2)->first()->name;
        $data->save();

        $data = new Order;
        $data->outlet_id = 2;
        $data->customer_type_id = 1;
        $data->customer_id = 2;
        $data->coupon_id = 1;
        $data->workstate_id = 2;
        $data->order_type_id = 2;
        $data->code = 'ABCD';
        $data->transaction_date = date("Y-m-d H:i:s");
        $data->customer_type_name = CustomerType::whereId(1)->first()->name;
        $data->customer_name = Customer::whereId(2)->first()->name;
        $data->coupon_name = Coupon::whereId(1)->first()->name;
        $data->coupon_amount = Coupon::whereId(1)->first()->amount;
        $data->workstate_name = Workstate::whereId(2)->first()->name;
        $data->order_type_name = OrderType::whereId(2)->first()->name;
        $data->save();
            
    }
}
