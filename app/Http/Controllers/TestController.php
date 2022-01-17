<?php

namespace App\Http\Controllers;

use App\Helpers\MenuHelper;
use App\Models\Customer;
use App\Models\MenuGroup;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index()
    {
        $data = Customer::whereHas('payments')->get();
        return response()->json($data, 200);
    }

}
