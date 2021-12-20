<?php

namespace App\Http\Controllers;

use App\Models\User;

class TestController extends Controller
{

    public function index()
    {
        $data = User::with('commissionXProduct')->get();
        return response()->json($data, 200);
    }

}
