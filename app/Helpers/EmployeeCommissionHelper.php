<?php

namespace App\Helpers;

use App\Models\CommissionXEmployee;
use App\Models\CommissionXProduct;
use App\Models\EmployeeCommission;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;

class EmployeeCommissionHelper
{
    public static function getUserBalance($userId)
    {
        $balance = EmployeeCommission::select('saldo')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->first()
            ->saldo ?? 0;
        return $balance;
    }

    public static function checkUserBalance($orderId): bool
    {
        $result = false;
        $orderDetailIds = OrderDetail::select('id')
            ->where('order_id', $orderId)
            ->get()
            ->pluck('id');
        $totalFeeAmount = EmployeeCommission::selectRaw('SUM(fee_amount) AS fee_amount')
            ->whereIn('order_detail_id', $orderDetailIds)
            ->first()->fee_amount ?? 0;
        $employeeCommissions = EmployeeCommission::select('user_id', 'saldo')
            ->whereIn('order_detail_id', $orderDetailIds)
            ->get()
            ->transform(function ($item) {
                $item->saldo = EmployeeCommissionHelper::getUserBalance($item->user_id);
                return $item;
            });
        foreach ($employeeCommissions as $data) {
            $result = $data->saldo < $totalFeeAmount;
            if ($result) break;
        }
        return $result;
    }

    public static function storeFromOrder(Order $order, OrderDetail $orderDetail)
    {
        $employees = json_decode($orderDetail->employees_id, true);
        $count = count($employees);
        foreach ($employees as $employee) {
            $commissionIds = CommissionXEmployee::select('commission_id')->where('employee_id', $employee['id'])->pluck('commission_id');
            $commissionXProducts = CommissionXProduct::select('commission_amount', 'is_percent')
                ->whereIn('commission_id', $commissionIds)
                ->where('product_id', $orderDetail->product_id)
                ->get();
            $arrFeeAmount = [];
            foreach ($commissionXProducts as $commissionXProduct) {
                if ($commissionXProduct->is_percent == 1) {
                    if ($orderDetail->is_quote == 0)
                        $amount = ($orderDetail->total_amount - ($orderDetail->promo_amount * $orderDetail->quantity)) / $orderDetail->quantity;
                    else
                        $amount = ($orderDetail->final_amount_after_quote - $orderDetail->tax_amount) / $orderDetail->quantity; // TODO : perlu di test
                    $feeAmount = ($amount * ($commissionXProduct->commission_amount / 100)) * ($orderDetail->quantity / $count);
                } else {
                    $feeAmount = $commissionXProduct->commission_amount * ($orderDetail->quantity / $count);
                }
                array_push($arrFeeAmount, $feeAmount);
            }
            if (count($arrFeeAmount) > 0) {
                $feeAmount = max($arrFeeAmount);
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
    }

    public static function storeFromOrderBackup(Order $order, OrderDetail $orderDetail)
    {
        $employees = json_decode($orderDetail->employees_id, true);
        $count = count($employees);
        foreach ($employees as $employee) {
            $commissionXEmployee = CommissionXEmployee::select('id', 'commission_id')->where('employee_id', $employee['id'])->first();
            if ($commissionXEmployee) {
                $commissionXProduct = CommissionXProduct::select('commission_amount', 'is_percent')
                    ->where([
                        ['product_id', $orderDetail->product_id],
                        ['commission_id', $commissionXEmployee->employee_id]
                    ])
                    ->first();
                $commissionAmount = $commissionXProduct->commission_amount ?? 0;
                if ($commissionXProduct != null) {
                    if ($commissionXProduct->is_percent == 1) {
                        if ($orderDetail->is_quote == 0)
                            $amount = ($orderDetail->total_amount - ($orderDetail->promo_amount * $orderDetail->quantity)) / $orderDetail->quantity;
                        else
                            $amount = ($orderDetail->final_amount_after_quote - $orderDetail->tax_amount) / $orderDetail->quantity;
                        $feeAmount = ($amount * ($commissionAmount / 100)) * ($orderDetail->quantity / $count);
                    } else {
                        $feeAmount = $commissionAmount * ($orderDetail->quantity / $count);
                    }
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
    }

    public static function void(OrderDetail $orderDetail)
    {
        $employeeCommissions = EmployeeCommission::select('outlet_id', 'user_id', 'order_detail_id', 'fee_amount', 'saldo')
            ->where('order_detail_id', $orderDetail->id)
            ->get()
            ->transform(function ($item) {
                $item->saldo = EmployeeCommissionHelper::getUserBalance($item->user_id);
                return $item;
            });
        $arrInsert = [];
        foreach ($employeeCommissions as $value) {
            $feeAmount = $value->fee_amount * -1;
            array_push($arrInsert, [
                'outlet_id' => $value->outlet_id,
                'user_id' => $value->user_id,
                'order_detail_id' => $value->order_detail_id,
                'fee_amount' => $feeAmount,
                'claim_amount' => 0,
                'saldo' => $value->saldo + $feeAmount,
                'order_workstate_id' => Constant::$ORDER_VOID,
                'description' => 'Void Order',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
        if (count($arrInsert) > 0) EmployeeCommission::insert($arrInsert);
    }
}
