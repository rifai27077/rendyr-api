<?php

namespace App\Helpers;

use App\Models\Order;

class OrderHelper
{

    // get simple order detail items
    public static function getOrderItems(Order $order): array
    {
        $orderItems = [];
        foreach ($order->orderDetails as $value) {
            if (fmod($value->quantity, 1) !== 0.00)
                $realQuantity = number_format($value->quantity, 2);
            else
                $realQuantity = intVal($value->quantity);
            array_push($orderItems, "$realQuantity x $value->product_name");
        }
        return $orderItems;
    }

}
