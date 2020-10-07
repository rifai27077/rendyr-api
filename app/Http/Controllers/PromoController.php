<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{

    // Construktor
    public function __construct()
    {

    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            $data = Promo::all()->except(1);

            if ($req->startDate && $req->endDate) {
                $data = Promo::where('start_date', '>=', $req->startDate)->where('end_date', '<=', $req->endDate)->where('id', '!=', 1)->get();
            }

            // Query Data
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                $url = 'promo';
                return view('component.action_column', compact('data', 'url'))->render();
            })
            ->addColumn('promo_type_name', function($data) {
                return $data->promoType->name;
            })
            ->editColumn('start_date', function($data) {
                return date('d-m-Y', strtotime($data->start_date));
            })
            ->editColumn('end_date', function($data) {
                return date('d-m-Y', strtotime($data->end_date));
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get Data
    public function fetch()
    {
        try {

            // Query Data
            $data = Promo::all();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }


    // Get 1 Data
    public function get($id)
    {
        try {

            // Query Data
            $data = Promo::findOrFail($id)->load('promoType');

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Detail
    public function detail($id)
    {
        try {

            // Query Data
            $data = Product::where('promo_id', $id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('sales_price', function($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->addColumn('category_name', function($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('product_image', function($data) {
                    return view('component.image', compact('data'));
                })
                ->addColumn('category_name', function($data) {
                    return $data->productCategory->name;
                })
                ->removeColumn('id')
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'promo_type_id' => 'required|numeric|exists:App\Models\PromoType,id',
            'name' => 'required|min:3',
            'description' => 'nullable',
            'start_date' => 'required|date|after:yesterday',
            'end_date' => 'required|date|after:start_date'
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Data
            $promo = new Promo;
            $promo->outlet_id = $req->outlet_id;
            $promo->promo_type_id = $req->promo_type_id;
            $promo->name = $req->name;
            $promo->description = $req->description;
            $promo->start_date = $req->start_date;
            $promo->end_date = $req->end_date;
            $promo->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $promo->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'promo_type_id' => 'required|numeric|exists:App\Models\PromoType,id',
            'name' => 'required|min:3',
            'description' => 'nullable',
            'start_date' => 'required|date|after:yesterday',
            'end_date' => 'required|date|after:start_date'

        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Update Data
            $promo = Promo::whereId($id)->first();
            $promo->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $promo->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Data
            Promo::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}
