<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Models\CommissionXProduct;
use App\Models\EmployeeCommission;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public function index(Request $req)
    {
        $outletId = 1050;
        EmployeeCommission::where('outlet_id', $outletId)->update(['saldo' => 0]);
        EmployeeCommission::where([
            ['outlet_id', $outletId]
        ])->chunkById(200, function ($items) {
            foreach ($items as $key => $item) {
                $balance = $item->fee_amount;
                if ($key > 0)
                    $balance = EmployeeCommission::select('saldo')->where([
                        ['user_id', $item->user_id],
                        ['id', '<', $item->id],
                    ])->orderBy('id', 'DESC')->first()->saldo ?? 0;
                $orderDetail = OrderDetail::find($item->order_detail_id);
                $this->updateData($orderDetail, $item->id, $balance);
            }
        });
        return response()->json(['message' => 'Operation Successfull']);
    }

    public function updateData(OrderDetail $orderDetail, $employeeCommissionId, $balance)
    {
        DB::transaction(function () use ($orderDetail, $employeeCommissionId, $balance) {
            $employees = json_decode($orderDetail->employees_id, true);
            $count = count($employees);
            $commissionXProduct = CommissionXProduct::select('commission_amount', 'is_percent')
                ->where('product_id', $orderDetail->product_id)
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
                $commission = EmployeeCommission::find($employeeCommissionId);
                if ($commission->fee_amount > 0) {
                    $commission->fee_amount = $feeAmount;
                    $commission->saldo = $balance + $feeAmount;
                } else {
                    $commission->saldo = $balance + $commission->fee_amount;
                }
                $commission->save();
            } else {
                $commission = EmployeeCommission::find($employeeCommissionId);
                $commission->saldo = $balance + $commission->fee_amount;
                $commission->save();
            }
        });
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
