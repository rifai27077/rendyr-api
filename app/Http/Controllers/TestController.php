<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Models\PaymentMethod;

class TestController extends Controller
{

    public function index()
    {
        $paymentMethod = PaymentMethod::where('id', '!=', Constant::$PAYMENT_TRANSFER)->whereIn('is_e_wallet', [1, 2, 3])->get();
        return response()->json($paymentMethod);
    }

}
