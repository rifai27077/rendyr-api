<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Models\Outlet;
use Illuminate\Http\Request;

class TestController extends Controller
{

    public function index(Request $req)
    {
        // change order detail coupon amount
        // $this->dispatch(new UpdateOrderDetailCouponJob());
        return response()->json(['message' => 'Nothing to see here']);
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
