<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(Request $req)
    {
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
