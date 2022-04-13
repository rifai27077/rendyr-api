<?php

namespace App\Http\Controllers;

use App\Models\OnlineReseller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OnlineResellerController extends Controller
{

    // fetch
    public function datatable(Request $req)
    {
        $data = new OnlineReseller();
        return DataTables::of($data->get())
            ->addIndexColumn()
            ->make(true);
    }

}
