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

    // datatable
    public function index(Request $req)
    {
        $data = PromoType::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '')
            $data = $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = PromoType::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->get();
        return response()->json($data);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = PromoType::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['id', $id]
        ])->first();
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // store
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
                'id' => $promoType->id,
                'name' => $promoType->name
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
