<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\OrderDetail;
use App\Models\Coupon;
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
        $orderDetail = OrderDetail::whereId(1)->first();
        $customer = Customer::whereId(2)->first();
        $coupon = Coupon::whereId(1)->first();
        $db = new Payment;
        $db->outlet_id = 2;
        $db->order_id = 1;
        $db->payment_method_id = 1;
        $db->customer_id = 2;
        $db->coupon_id = 1;
        $db->payment_code = Str::random(8);
        $db->payment_method_name = PaymentMethod::whereId(1)->first()->name;
        $db->customer_name = $customer->name;
        $db->total_amount = $orderDetail->total_amount;
        $db->coupon_amount = $coupon->amount;
        $db->final_amount = ($orderDetail->total_amount - $coupon->amount);
        $db->payment_amount = $db->final_amount;
        $db->change_amount = 0;
        $db->save();

        $orderDetail = OrderDetail::whereId(2)->first();
        $customer = Customer::whereId(2)->first();
        $coupon = Coupon::whereId(2)->first();
        $db = new Payment;
        $db->outlet_id = 2;
        $db->order_id = 2;
        $db->payment_method_id = 1;
        $db->customer_id = 2;
        $db->coupon_id = 2;
        $db->payment_code = Str::random(8);
        $db->payment_method_name = PaymentMethod::whereId(1)->first()->name;
        $db->customer_name = $customer->name;
        $db->total_amount = $orderDetail->total_amount;
        $db->coupon_amount = $coupon->amount;
        $db->final_amount = ($orderDetail->total_amount - $coupon->amount);
        $db->payment_amount = $db->final_amount;
        $db->change_amount = 0;
        $db->save();

        $orderDetail = OrderDetail::whereId(3)->first();
        $customer = Customer::whereId(2)->first();
        $coupon = Coupon::whereId(1)->first();
        $db = new Payment;
        $db->outlet_id = 2;
        $db->order_id = 3;
        $db->payment_method_id = 1;
        $db->customer_id = 2;
        $db->coupon_id = 1;
        $db->payment_code = Str::random(8);
        $db->payment_method_name = PaymentMethod::whereId(1)->first()->name;
        $db->customer_name = $customer->name;
        $db->total_amount = $orderDetail->total_amount;
        $db->coupon_amount = $coupon->amount;
        $db->final_amount = ($orderDetail->total_amount - $coupon->amount);
        $db->payment_amount = $db->final_amount;
        $db->change_amount = 0;
        $db->save();

    }
}
