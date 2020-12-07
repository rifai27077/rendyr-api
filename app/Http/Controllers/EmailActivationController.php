<?php

namespace App\Http\Controllers;

use App\Models\EmailActivationCode;
use Illuminate\Http\Request;

class EmailActivationController extends Controller
{

    // Check Token
    public function checkToken(Request $req)
    {
        $data = EmailActivationCode::where('token', $req->unique)->first();
        if ($data === null) {
            $return = false;
        } else {
            $return = true;
        }
        return response()->json($return, 200);
    }

}