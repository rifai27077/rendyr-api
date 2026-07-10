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
            ->orderBy('id', 'DESC')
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
        $employeeCommissions = EmployeeCommission::select('user_id', 'saldo', 'fee_amount')
            ->whereIn('order_detail_id', $orderDetailIds)
            ->get()
            ->transform(function ($item) use ($orderDetailIds) {
                $item->saldo = EmployeeCommissionHelper::getUserBalance($item->user_id);
                $item->total_fee_amount = EmployeeCommission::selectRaw('SUM(fee_amount) AS fee_amount')
                    ->where('user_id', $item->user_id)
                    ->whereIn('order_detail_id', $orderDetailIds)
                    ->first()->fee_amount ?? 0;
                return $item;
            });
        foreach ($employeeCommissions as $data) {
            $result = $data->saldo < $data->total_fee_amount;
            if ($result) break;
        }
        return $result;
    }

    public static function storeFromOrder(Order $order, OrderDetail $orderDetail)
    {
        $employees = json_decode($orderDetail->employees_id, true);
        $employees = array_unique($employees, SORT_REGULAR);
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
                    $amount = OrderDetailHelper::getProductAmount($orderDetail);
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
        if (count($arrInsert) > 0) {
            EmployeeCommission::insert($arrInsert);
            foreach ($employeeCommissions as $value) {
                self::recalculateBalance($value->user_id, $value->outlet_id);
            }
        }
    }

    public static function recalculateBalance($userId, $outletId = null)
    {
        EmployeeCommission::withoutEvents(function () use ($userId, $outletId) {
            $query = EmployeeCommission::where('user_id', $userId);
            if ($outletId) {
                $query->where('outlet_id', $outletId);
            }
            $commissions = $query->orderBy('id', 'ASC')->get();

            $runningBalance = 0.00;
            foreach ($commissions as $commission) {
                $runningBalance = $runningBalance + $commission->fee_amount - $commission->claim_amount;
                if ($commission->saldo != $runningBalance) {
                    $commission->saldo = $runningBalance;
                    $commission->save();
                }
            }
        });
    }
}
