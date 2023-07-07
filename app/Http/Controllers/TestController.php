<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Helpers\Constant;
use App\Helpers\EmployeeCommissionHelper;
use App\Helpers\OrderDetailHelper;
use App\Models\CommissionXEmployee;
use App\Models\CommissionXProduct;
use App\Models\EmployeeCommission;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(Request $req)
    {
        return response()->json(['message' => 'hello world']);
    }

    public function fixData()
    {
        $orderDetail = OrderDetail::find(265795);
        $orderDetail->employees_id = '[{"id":1411}]';
        $orderDetail->save();
        EmployeeCommissionHelper::storeFromOrder($orderDetail->order, $orderDetail);
        $orderDetail = OrderDetail::find(265796);
        $orderDetail->employees_id = '[{"id":1411}]';
        $orderDetail->save();
        EmployeeCommissionHelper::storeFromOrder($orderDetail->order, $orderDetail);
        return response()->json(['message' => 'successfull']);
    }

    public function partialInsert(Order $order, OrderDetail $orderDetail, $userId)
    {
        $employees = json_decode($orderDetail->employees_id, true);
        $count = count($employees);
        $commissionIds = CommissionXEmployee::select('commission_id')->where('employee_id', $userId)->pluck('commission_id');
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
            $balance = EmployeeCommissionHelper::getUserBalance($userId);
            $commission->outlet_id = $order->outlet_id;
            $commission->user_id = $userId;
            $commission->order_detail_id = $orderDetail->id;
            $commission->fee_amount = $feeAmount;
            $commission->claim_amount = 0;
            $commission->saldo = $balance + $feeAmount;
            $commission->order_workstate_id = $order->workstate_id;
            $commission->save();
        }
    }

    public function partialVoid(OrderDetail $orderDetail, $userId)
    {
        $employeeCommissions = EmployeeCommission::select('outlet_id', 'user_id', 'order_detail_id', 'fee_amount', 'saldo')
            ->where([
                ['order_detail_id', $orderDetail->id],
                ['user_id', $userId]
            ])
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
                'description' => 'Kesalahan input komisi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
        if (count($arrInsert) > 0) EmployeeCommission::insert($arrInsert);
    }

    public function void(OrderDetail $orderDetail)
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
                'description' => 'Kesalahan input komisi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
        if (count($arrInsert) > 0) EmployeeCommission::insert($arrInsert);
    }

    public function refactorData()
    {
        EmployeeCommission::where('user_id', 1410)
            ->whereDate('created_at', '>=', '2023-07-02')
            ->chunkById(100, function ($items) {
                foreach ($items as $index => $item) {
                    if ($index > 0) {
                        if ($item->fee_amount > 0) {
                            if ($items[$index - 1]->saldo + $item->fee_amount != $item->saldo) {
                                $item->saldo = $items[$index - 1]->saldo + $item->fee_amount;
                                $item->save();
                            }
                        }
                        if ($item->claim_amount > 0) {
                            if ($items[$index - 1]->saldo - $item->claim_amount != $item->saldo) {
                                $item->saldo = $items[$index - 1]->saldo - $item->claim_amount;
                                $item->save();
                            }
                        }
                    }
                }
            });
        return response()->json(['message' => 'success']);
    }

    public function testSendWaAfterRegister($outlet_id)
    {
        $sendwa = AlatWaHelper::sendWaAfterRegister($outlet_id);
        return $sendwa;
    }

    public function testSendWaAfterCreateInvoice($outlet_id, $subscription_package_id, $billing_id)
    {
        $sendwa = AlatWaHelper::sendWaAfterCreateInvoice($outlet_id, $subscription_package_id, $billing_id);
        return $sendwa;
    }

    public static function testSendWaAfterInvoicePaid($outlet_id, $subscription_package_id, $billing_id)
    {
        $sendwa = AlatWaHelper::sendWaAfterInvoicePaid($outlet_id, $subscription_package_id, $billing_id);
        return $sendwa;
    }
}
