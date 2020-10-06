<?php

namespace App\Http\Controllers;

use App\Models\Company;

class TestController extends Controller
{

    public function index()
    {
        return Company::whereId(1)->first()->name;
    }

}