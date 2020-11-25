<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTable;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index(Request $req,$id)
    {
        return OrderTable::with('table')->first()->table;
    }

}