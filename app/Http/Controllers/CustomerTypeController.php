<?php

namespace App\Http\Controllers;

use App\Models\CustomerType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CustomerTypeController extends Controller
{

    // validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'name' => 'required|min:3|max:255',
            'description' => 'nullable',
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'panjang :attribute minimal 3 karakter',
            'max' => 'panjang :attribute maksimal 255 karakter'
        ], [
            'name' => 'Nama',
            'description' => 'Deskripsi'
        ]);
    }

    // datatable
    public function index(Request $req)
    {
        try {
            $data = CustomerType::where('outlet_id', $req->outlet_id);
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // fetch
    public function fetch(Request $req)
    {
        try {
            $data = CustomerType::where('outlet_id', $req->outlet_id)->get();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get(Request $req, $id)
    {
        try {
            $data = CustomerType::find($id);
            if (!$data) {
                return response()->make('', 204);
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
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $customerType = CustomerType::create($req->all());
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $customerType->id,
                'name' => $customerType->name
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $customerType = CustomerType::whereId($id)->first();
            $customerType->update($req->except('_method'));
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $customerType->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // delete
    public function delete($id)
    {
        try {
            CustomerType::whereId($id)->delete();
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
