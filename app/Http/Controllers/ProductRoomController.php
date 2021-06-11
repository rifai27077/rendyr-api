<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class ProductRoomController extends Controller
{

    // Index Page
    public function kitchen(Request $req)
    {
        try {
            $data = Product::where('outlet_id', $req->outlet_id)->where('room_type',1)->get();

            // dd($data);
            // Query Data
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($data) use($req) {
                    $url = 'product-room';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->rawColumns(['action'])
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function bar(Request $req)
    {
        try {
            $data = Product::where('outlet_id', $req->outlet_id)->where('room_type',2)->get();

            // dd($data);
            // Query Data
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($data) use($req) {
                    $url = 'product-room';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('selling_type_name', function ($data) {
                    return $data->sellingType->name;
                })
                ->rawColumns(['action'])
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function dataKitchen(Request $req)
    {
        try {

            // Query Data
            $data = Product::where('outlet_id', $req->outlet_id)->where('room_type',1)->get();

            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    public function dataBar(Request $req)
    {
        try {

            // Query Data
            $data = Product::where('outlet_id', $req->outlet_id)->where('room_type',2)->get();

            return response()->json($data);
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
             $data = Product::where([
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
    public function updateKitchen(Request $req)
    {

        // Berhasil
        try {

            for($a = 0;$a < count($req->dataId);$a++)
            {
                $data = Product::whereId($req->dataId[$a])->first();
                $data->room_type = 2;
                $data->update();

                if($a+1 == count($req->dataId)){
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Berhasil Mengubah Data!',
                        'id' => $data->id
                    ]);
                }
            }

            return response()->json(['id' => $data->id], 200);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // Update Data
    public function updateBar(Request $req)
    {

        // Berhasil
        try {

            for($a = 0;$a < count($req->dataId);$a++)
            {
                $data = Product::whereId($req->dataId[$a])->first();
                $data->room_type = 1;
                $data->update();

                if($a+1 == count($req->dataId)){
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Berhasil Mengubah Data!',
                        'id' => $data->id
                    ]);
                }
            }

            return response()->json(['id' => $data->id], 200);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }




}
