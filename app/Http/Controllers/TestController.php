<?php

namespace App\Http\Controllers;

use App\Jobs\UpdateOutletMenuAccessJob;
use Illuminate\Http\Request;

class TestController extends Controller
{

    public function index(Request $req)
    {
        dispatch(new UpdateOutletMenuAccessJob());        
        return response()->json('perintah berhasil dijalankan harap tunggu');
    }

}
