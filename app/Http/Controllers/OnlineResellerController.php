<?php

namespace App\Http\Controllers;

use App\Models\CommissionXOnlineReseller;
use App\Models\CommissionXProduct;
use App\Models\OnlineReseller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OnlineResellerController extends Controller
{

    // datatable
    public function datatable(Request $req)
    {
        $data = new OnlineReseller();
        // excepts
        if ($req->has('excepts') && $req->excepts != '') {
            $data = $data->whereNotIn('id', $req->excepts);
        }
        // filter products
        if ($req->has('products') && $req->products != '') {
            $data = $data->whereDoesntHave('commissions.commissionXProducts', function (Builder $query) use ($req) {
                $query->whereIn('product_id', $req->products);
                if ($req->has('deleted') && $req->deleted != '') {
                    $query->whereNotIn('online_reseller_id', $req->deleted);
                }
            });
        }
        return DataTables::eloquent($data->orderBy('name'))
            ->addIndexColumn()
            ->orderColumn('name', function($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('name', $order);
            })
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = OnlineReseller::all();
        return response()->json($data);
    }

    // fetch by product
    public function fetchByProduct(Request $req, $productId)
    {
        $commissionId = CommissionXProduct::where('product_id', $productId)->whereHas('commission', function (Builder $query) {
            $query->where('is_online_reseller', 1);
        })->get()->pluck('commission_id');
        $onlineResellers = CommissionXOnlineReseller::whereIn('commission_id', $commissionId)->get()->transform(function ($item) {
            $item->name = $item->onlineReseller->name ?? '';
            $item->image = $item->onlineReseller->image ?? '';
            return collect($item)->forget('online_reseller');
        });
        return response()->json($onlineResellers);
    }

}
