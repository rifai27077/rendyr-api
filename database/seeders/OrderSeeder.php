<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\CustomerType;
use App\Models\Workstate;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{

    public function run()
    {
        date_default_timezone_set('Asia/Jakarta');

        // Truncate Table
        Order::truncate();

        // Seed Table
        $data = new Order;
        $data->outlet_id = 1;
        $data->customer_type_id = 1;
        $data->customer_id = 2;
        $data->coupon_id = 2;
        $data->workstate_id = 1;
        $data->code = 'ABCD';
        $data->transaction_date = date("Y-m-d H:i:s");
        $data->company_name = Company::whereId(1)->first()->name;
        $data->customer_type_name = CustomerType::whereId(1)->first()->name;
        $data->customer_name = Customer::whereId(2)->first()->name;
        $data->coupon_name = Coupon::whereId(2)->first()->name;
        $data->workstate_name = Workstate::whereId(1)->first()->name;
        $data->is_delivery = 1;
        $data->description = 'Pesanan 1';
        $data->save();

        $data = new Order;
        $data->outlet_id = 1;
        $data->customer_type_id = 2;
        $data->customer_id = 3;
        $data->coupon_id = 3;
        $data->workstate_id = 1;
        $data->code = 'ABCD';
        $data->transaction_date = date("Y-m-d H:i:s");
        $data->company_name = Company::whereId(1)->first()->name;
        $data->customer_type_name = CustomerType::whereId(2)->first()->name;
        $data->customer_name = Customer::whereId(3)->first()->name;
        $data->coupon_name = Coupon::whereId(3)->first()->name;
        $data->workstate_name = Workstate::whereId(1)->first()->name;
        $data->is_delivery = 1;
        $data->description = 'Pesanan 1';
        $data->save();
            
    }
}
