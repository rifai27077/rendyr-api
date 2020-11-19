<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTable;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index()
    {
        return OrderTable::with('table')->first()->table;
    }

}