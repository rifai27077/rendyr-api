<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index(Request $req,$id)
    {
        $data = Message::where(['is_read'=>0,
        'to'=>$id,
        'from'=>$req->from])->get();
        return response()->json($data);

    }

}