<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Payment::truncate();

        // Seed Table
        $db = new Payment;
        $db->outlet_id = 1;
        $db->order_id = 1;
        $db->payment_method_id = 1;
        $db->customer_id = 1;
        $db->code = Str::random(8);
        $db->payment_method_name = PaymentMethod::whereId(1)->first()->name;
        $db->customer_name = Customer::whereId(1)->first()->name;
        $db->amount = 50000;
        $db->save();

        $db = new Payment;
        $db->outlet_id = 1;
        $db->order_id = 2;
        $db->payment_method_id = 1;
        $db->customer_id = 2;
        $db->code = Str::random(8);
        $db->payment_method_name = PaymentMethod::whereId(1)->first()->name;
        $db->customer_name = Customer::whereId(2)->first()->name;
        $db->amount = 95000;
        $db->save();

    }
}
