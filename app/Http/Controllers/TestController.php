<?php

namespace App\Http\Controllers;

use App\Models\CommissionXOnlineReseller;
use App\Models\OnlineReseller;
use App\Models\Product;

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
        // $commissionId = CommissionXProduct::where('product_id', 6)->whereHas('commission', function (Builder $query) {
        //     $query->where('is_online_reseller', 1);
        // })->get()->pluck('commission_id');
        // $onlineResellers = CommissionXOnlineReseller::where('commission_id', $commissionId)->get()->transform(function ($item) {
        //     $item->name = $item->onlineReseller->name;
        //     $item->name = $item->onlineReseller->name;
        //     return collect($item)->forget('online_reseller');
        // });
        // return response()->json($onlineResellers);
        // $query = DB::raw("
        //     update `outlets` set `end_date` = DATE_ADD(`start_date`, INTERVAL `active_period` DAY), `outlets`.`updated_at` = 2022-04-21 19:59:51 where not exists (select * from `billings` where `outlets`.`id` = `billings`.`outlet_id` and `billings`.`deleted_at` is null) and `outlets`.`deleted_at` is null)
        // ");
        return OnlineReseller::whereDoesntHave('commissionXOnlineReseller')->get();
        return 'API TEST';
    }

}
