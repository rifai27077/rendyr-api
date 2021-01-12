<?php

namespace App\Http\Controllers;

use App\Mail\TestEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TestController extends Controller
{

    public function index()
    {
        $data['name'] = 'Andra';
        $data['outlet_pin'] = Str::random(6);
        Mail::to('andra.yuda0308@gmail.com')->send(new TestEmail($data));

        return response()->json([
            'berhasil'
        ], 200);
    }

}
