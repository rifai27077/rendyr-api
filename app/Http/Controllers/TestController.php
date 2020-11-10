<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index()
    {
        return Order::has('workstate')->whereHas('orderDetails.product', function (Builder $query) {
            $query->where('selling_type_id', 1);
        })->orderBy('workstate_id')->with('orderDelivery')->get();
    }

}