<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class ProductStatusController extends Controller
{


    // Index Page
    public function datas(Request $req)
    {
        try {

            // Query Data
            $data = OrderDetail::where('order_details.outlet_id', $req->outlet_id)->whereHas('product', function(Builder $query ) {
                $query->where('room_type', 1);
            })->orderBy('order_id', 'DESC')->get();

            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // Index Page
    public function index(Request $req)
    {
        try {

            // OrderDetail::whereHas('product', function(Builder $query ) {
            //     $query->where('room_type', 1);
            // })->with('product')->get();
            // Query Data
            if($req->status == "latest"){
                $data = OrderDetail::where('order_details.outlet_id', $req->outlet_id)->where('product_status_id','!=',3)->whereHas('product', function(Builder $query ) {
                    $query->where('room_type', 1);
                })->orderBy('order_id', 'DESC')->get();
            }else if($req->status == "finish"){
                $data = OrderDetail::where('order_details.outlet_id', $req->outlet_id)->where('product_status_id',3)->whereHas('product', function(Builder $query ) {
                    $query->where('room_type', 1);
                })->orderBy('order_id', 'DESC')->get();
            }else if($req->status == "all"){
                $data = OrderDetail::where('order_details.outlet_id', $req->outlet_id)->whereHas('product', function(Builder $query ) {
                    $query->where('room_type', 1);
                })->orderBy('order_id', 'DESC')->get();
            }


            // dd($data);
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) use($req) {
                $url = 'product-statuses';
                $outlet_id = $req->outlet_id;
                return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->addColumn('order_id', function($data) {
                return $data->order_id;
            })
            ->addColumn('product_name', function($data) {
                return $data->product_name;
            })
            ->addColumn('quantity', function($data) {
                return $data->quantity;
            })
            ->addColumn('product_status', function($data) {
                return $data->productStatus->name ?? '';
            })

            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

     // Get 1 Data
     public function get(Request $req, $id)
     {
         try {

             // Query Data
             $data = OrderDetail::where([
                 ['outlet_id', $req->outlet_id],
                 ['id', $id]
             ])->first();

             // Return JSON
             return response()->json($data);

         } catch (\Exception $e) {

             // Return Exception Message
             return response()->json($e->getMessage(), 500);

         }
    }


    // Update Data
    public function update(Request $req, $id)
    {

        // Berhasil
        try {

            // Query Update Data
            $data = OrderDetail::whereId($id)->first();
            $data->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $data->id
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }




}
