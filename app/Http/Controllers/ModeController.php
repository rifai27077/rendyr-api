<?php

namespace App\Http\Controllers;

use App\Models\Mode;
use Illuminate\Http\Request;

class ModeController extends Controller
{
    
    // fetch
    public function fetch()
    {
        $modes = Mode::all();
        return response()->json($modes);
    }

}
