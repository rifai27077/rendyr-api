<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class ProductStatusController extends Controller
{

    // fetch
    public function fetch(Request $req)
    {
        $data = OrderDetail::where('order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->whereHas('product', function (Builder $query) use ($req) {
                $query->where('room_type', $req->has('room_type') ? $req->room_type : 1);
            })->orderBy('order_id', 'DESC')->get();
        // response
        return response()->json($data);
    }

    // datatable
    public function index(Request $req)
    {
        $data = OrderDetail::with('productStatus:id,name')
            ->select('order_details.*')
            ->where('order_details.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->whereHas('product', function (Builder $query) use ($req) {
                $query->where('room_type', $req->has('room_type') ? $req->room_type : 1);
            });
        // filter status
        if ($req->status == "latest") {
            $data = $data->where('product_status_id', '!=', 3);
        } else if ($req->status == "finish") {
            $data = $data->where('product_status_id', 3);
        } else if ($req->status == "all") {
            $data = $data;
        }
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('product_status_id')->orderBy('order_id', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->make(true);
    }

    // get
    public function get(Request $req, $orderDetailId)
    {
        $data = OrderDetail::where([
            ['id', $orderDetailId],
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
        ])->first();
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // update product status
    public function updateProductStatus(Request $req, $orderDetailId)
    {
        $data = OrderDetail::where([
            ['id', $orderDetailId],
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
        ])->first();
        if (!$data)
            return response()->make('', 204);
        $data->product_status_id = $req->has('product_status_id') ? $req->product_status_id : $data->product_status_id;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil mengubah status pesanan',
        ]);
    }

}
