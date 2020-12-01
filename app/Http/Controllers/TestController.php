<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTable;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class TestController extends Controller
{

    public function index()
    {
        return Hash::make('password');
        return Hash::check('password', '$2y$10$UdRDEQsekRG8vAjSykvI1uBK9N3/Rzdu0oJZ0dv0HR9e0/GfeYQ7S');
    }

}