<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Models\EmployeeCommission;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(Request $req)
    {
        return response()->json(['message' => 'hello world']);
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
