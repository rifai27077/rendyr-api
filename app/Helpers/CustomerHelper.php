<?php

namespace App\Helpers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerHelper
{
    public static function storeFromOrder(Request $req, $data, $orderId, $purpose)
    {
        if ($purpose == 'update')
            $customer = Customer::find($req->customer_id);
        else
            $customer = new Customer;
        $customer->outlet_id = $req->outlet_id;
        $customer->name = $data['customer_name'];
        $customer->phone = $data['customer_phone'];
        if (array_key_exists('customer_email', $data))
            $customer->email = $data['customer_email'];
        if (array_key_exists('customer_address', $data))
            $customer->address = $data['customer_address'];
        $customer->save();
        $order = Order::find($orderId);
        if ($order) {
            $order->customer_id = $customer->id;
            $order->customer_name = $customer->name;
            $order->save();
        }
    }
}
