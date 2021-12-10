<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\CommissionXProductXEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CommissionController extends Controller
{

    // form validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'name' => 'required|max:255',
            'amount' => 'required',
            'products' => 'required|array',
            'employees' => 'required|array'
        ], [
            'required' => ':attribute tidak boleh kosong',
            'max' => 'panjang maksimal 255 karakter',
            'array' => 'bentuk data tidak valid'
        ], [
            'name' => 'Nama',
            'amount' => 'Nominal',
            'products' => 'Produk',
            'employees' => 'Pegawai'
        ]);
    }

    // datatable
    public function datatable(Request $req)
    {
        try {
            $data = Commission::where('outlet_id', $req->outlet_id);
            if ($req->startDate && $req->endDate) {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            return DataTables::of($data->get())
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // fetch
    public function fetch(Request $req)
    {
        try {
            $data = Commission::where('outlet_id', $req->outlet_id);
            if ($req->has('paginate') && $req->paginate == "true") {
                $req->page == 1 ? $skip = 0 : $skip = $req->page * $req->limit;
                $data = $data->skip($skip)->take($req->limit)->get();
            } else {
                $data = $data->get();
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get($id)
    {
        try {
            $data = Commission::find($id);
            if (!$data) {
                return response()->json([
                    'title' => 'not found',
                    'message' => 'data tidak ditemukan',
                    'id' => $id
                ], 204);
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // store
    public function store(Request $req)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // insert data
        $data = new Commission();
        $data->outlet_id = $req->has('outlet_id') ? $req->outlet_id : 0;
        $data->name = $req->has('name') ? $req->name : '';
        $data->amount = $req->has('amount') ? str_replace(['.', ','], ['', ''], $req->amount) : 0;
        $data->save();
        // insert data relation
        foreach ($req->list as $key => $value) {
            $relation = new CommissionXProductXEmployee();
            $relation->commission_id = $data->id;
            $relation->product_id = $value['product_id'];
            $relation->employee_id = $value['employee_id'];
            $relation->commission_name = $data->name;
            $relation->commission_amount = $data->amount;
            $relation->save();
        }
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $data->id
        ]);
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // insert data
        $data = Commission::find($id);
        if (!$data) {
            return response()->json([
                'title' => 'not found',
                'message' => 'data tidak ditemukan',
                'id' => $id
            ], 204);
        }
        $data->outlet_id = $req->has('outlet_id') ? $req->outlet_id : $data->outlet_id;
        $data->name = $req->has('name') ? $req->name : $data->name;
        $data->amount = $req->has('amount') ? str_replace(['.', ','], ['', ''], $req->amount) : $data->amount;
        $data->save();
        // delete old data relation
        $oldRelation = CommissionXProductXEmployee::where('commission_id', $data->id)->first();
        if ($oldRelation) {
            $oldRelation->forceDelete();
        }
        // insert data relation
        foreach ($req->list as $key => $value) {
            $relation = new CommissionXProductXEmployee();
            $relation->commission_id = $data->id;
            $relation->product_id = $value['product_id'];
            $relation->employee_id = $value['employee_id'];
            $relation->commission_name = $data->name;
            $relation->commission_amount = $data->amount;
            $relation->save();
        }
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $data->id
        ]);
    }

    // delete
    public function delete($id)
    {
        try {
            // Delete Data
            DB::transaction(function () use ($id) {
                $data = Commission::find($id);
                $relation = CommissionXProductXEmployee::where('commission_id', $data->id)->first();
                if ($relation) {
                    $relation->forceDelete();
                }
                if (!$data) {
                    return response()->json([
                        'title' => 'not found',
                        'message' => 'data tidak ditemukan',
                        'id' => $id
                    ], 204);
                }
                $data->delete();
                // TODO delete data relation
            });
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
