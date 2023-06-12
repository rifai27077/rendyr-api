<?php

namespace App\Helpers;

use App\Models\CommissionXProduct;
use App\Models\EmployeeCommission;
use App\Models\Order;
use App\Models\OrderDetail;

class EmployeeCommissionHelper
{
    public static function getUserBalance($userId)
    {
        $balance = EmployeeCommission::where([
            ['user_id', $userId],
            ['order_workstate_id', 2]
        ])->orderBy('created_at', 'DESC')
            ->first()
            ->saldo ?? 0;
        return $balance;
    }

    public static function storeFromOrder(Order $order, OrderDetail $orderDetail)
    {
        $employees = json_decode($orderDetail->employees_id);
        $count = count($employees);
        foreach ($employees as $employee) {
            $commissionXProduct = CommissionXProduct::select('commission_amount', 'is_percent')
                ->where('product_id', $orderDetail->product_id)
                ->first();
            $employeeAmount = $commissionXProduct->commission_amount ?? 0;
            if ($commissionXProduct != null) {
                if ($commissionXProduct->is_percent == 1)
                    $feeAmount = ($orderDetail->amount * $employeeAmount / 100) * $employee['quantity'] / $count;
                else
                    $feeAmount = $employeeAmount * $employee['quantity'] / $count;
            }
            $commission = new EmployeeCommission();
            $balance = EmployeeCommissionHelper::getUserBalance($employee['id']);
            $commission->outlet_id = $order->outlet_id;
            $commission->user_id = $employee['id'];
            $commission->order_detail_id = $orderDetail->id;
            $commission->fee_amount = $feeAmount;
            $commission->claim_amount = 0;
            $commission->saldo = $balance + $feeAmount;
            $commission->order_workstate_id = $order->workstate_id;
            $commission->save();
        }
    }

    public static function void(OrderDetail $orderDetail)
    {
        $data = new EmployeeCommission();
    }
}
