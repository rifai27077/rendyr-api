<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use App\Models\Customer;

class TestController extends Controller
{

    public function index()
    {
        $orderCode = Payment::orderByDesc('id')->first();

        return response()->json(Payment::orderByDesc('id')->first());
    }

}