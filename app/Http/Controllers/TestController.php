<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Order;

class TestController extends Controller
{

    public function index()
    {
        return Order::all()->load('orderDelivery');
    }

}