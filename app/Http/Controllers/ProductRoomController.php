<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductRoomController extends Controller
{

    // datatable
    public function datatable(Request $req)
    {
        $data = Product::with('productCategory:id,name')
            ->select('products.*')
            ->where([
                ['products.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['products.room_type', $req->has('room_type') ? $req->room_type : 1]
            ]);
        // default order
        if (!$req->has('orders'))
            $data = $data->orderBy('products.created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->make(true);
    }

    // move product from kitchen to bar
    public function moveToBar(Request $req)
    {
        Product::whereIn('id', json_decode($req->items))->update([
            'room_type' => 2
        ]);
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil memindahkan produk'
        ]);
    }

    // move product from bar to kitchen
    public function moveToKitchen(Request $req)
    {
        Product::whereIn('id', json_decode($req->items))->update([
            'room_type' => 1
        ]);
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil memindahkan produk'
        ]);
    }

}
