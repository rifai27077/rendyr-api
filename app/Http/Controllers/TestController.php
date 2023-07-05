<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Helpers\Constant;
use App\Helpers\EmployeeCommissionHelper;
use App\Models\EmployeeCommission;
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
        $orderDetail = OrderDetail::find(264365);
        $this->void($orderDetail);
        OrderDetail::where('id', 264365)->update(['employees_id' => '[{"id":1409}]']);
        $orderDetail = OrderDetail::find(264365);
        EmployeeCommissionHelper::storeFromOrder($orderDetail->order, $orderDetail);
        // second process
        $orderDetails = OrderDetail::whereIn('id', [263140, 263141]);
        $orderDetails->update(['employees_id' => '[{"id":1410}]']);
        foreach ($orderDetails->get() as $item) {
            EmployeeCommissionHelper::storeFromOrder($item->order, $item);
        }
        return response()->json(['message' => 'successfull']);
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
