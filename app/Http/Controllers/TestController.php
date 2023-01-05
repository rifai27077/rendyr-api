<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use Illuminate\Http\Request;

class TestController extends Controller
{

    public function index(Request $req)
    {
        // change order detail coupon amount
        // $this->dispatch(new UpdateOrderDetailCouponJob());
        return response()->json(['message' => 'Nothing to see here']);
    }
}
