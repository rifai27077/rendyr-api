<?php

namespace App\Helpers;

use App\Models\Order;

class OrderHelper
{
    public static function getOrderItems(Order $order): array
    {
        $orderItems = [];
        foreach ($order->orderDetails as $value) {
            $realQuantity = Util::cleanDecimal($value->quantity);
            array_push($orderItems, "$realQuantity x $value->product_name");
        }
        return $orderItems;
    }
}
