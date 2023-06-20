<?php

namespace App\Helpers;

use App\Models\OrderDetail;

class OrderDetailHelper
{
    public static function getProductAmount(OrderDetail $orderDetail)
    {
        if ($orderDetail->is_quote == 0)
            $amount = ($orderDetail->total_amount - ($orderDetail->promo_amount * $orderDetail->quantity)) / $orderDetail->quantity;
        else
            $amount = ($orderDetail->final_amount_after_quote - $orderDetail->tax_amount) / $orderDetail->quantity; // TODO : perlu di test
        return $amount;
    }
}
