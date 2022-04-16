<?php

namespace App\Http\Controllers;

use App\Models\CommissionXOnlineReseller;
use App\Models\CommissionXProduct;
use App\Models\OnlineReseller;
use Illuminate\Database\Eloquent\Builder;

class TestController extends Controller
{

    public function index()
    {
        // // change new outlet pin
        // $outlets = Outlet::all();
        // foreach($outlets as $loop) {
        //     $outlet = Outlet::find($loop->id);
        //     $outlet->outlet_pin = Crypt::encrypt("123456");
        //     $outlet->save();
        // }
        // return response()->json([
        //     'done' => $outlets
        // ]);
        $commissionId = CommissionXProduct::where('product_id', 6)->whereHas('commission', function (Builder $query) {
            $query->where('is_online_reseller', 1);
        })->get()->pluck('commission_id');
        $onlineResellers = CommissionXOnlineReseller::where('commission_id', $commissionId)->get()->transform(function ($item) {
            $item->name = $item->onlineReseller->name;
            $item->name = $item->onlineReseller->name;
            return collect($item)->forget('online_reseller');
        });
        return response()->json($onlineResellers);
    }
}
