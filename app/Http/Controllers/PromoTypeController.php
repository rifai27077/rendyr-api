<?php

namespace App\Http\Controllers;

use App\Models\PromoType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PromoTypeController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required'
        ], [
            'name.required' => 'Kolom nama tidak boleh kosong'
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            $data = PromoType::where('outlet_id', $req->outlet_id);

            if ($req->startDate && $req->endDate) {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }

            // Query Data
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('action', function($data) use($req) {
                $url = 'promo-type';
                $outlet_id = $req->outlet_id;
                $purpose = $req->purpose;
                return view('component.promo_type_action_column', compact('data', 'url', 'outlet_id', 'purpose'))->render();
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = PromoType::where('outlet_id', $req->outlet_id)->get();

            // Return JSON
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
            $data = PromoType::where([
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


    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Data
            $promoType = PromoType::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $promoType->id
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
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Update Data
            $promoType = PromoType::whereId($id)->first();
            $promoType->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $promoType->id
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
            PromoType::whereId($id)->delete();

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
