<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Support\Facades\Crypt;

class TestController extends Controller
{

    public function index()
    {
        // change new outlet pin
        $outlets = Outlet::all();
        foreach($outlets as $loop) {
            $outlet = Outlet::find($loop->id);
            // $outlet->outlet_pin = Crypt::encrypt(Crypt::decrypt($outlet->outlet_pin));
            $outlet->outlet_pin = Crypt::encrypt("123456");
            $outlet->save();
        }
        return response()->json([
            'done' => $outlets
        ]);
    }

}
