<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SupplierController extends Controller
{

    // Validation
    private function validation(Request $req, $id = null)
    {
        $rules = [
            'outlet_id' => 'required|exists:outlets,id',
            'name' => 'required',
            'email' => 'nullable|email:rfc,dns|unique:suppliers,email,NULL,id,deleted_at,NULL',
            'telephone' => 'nullable|numeric',
            'phone' => 'required|numeric',
            'address' => 'nullable',
            'description' => 'nullable'
        ];
        if ($id) {
            $rules['email'] = 'nullable|email:rfc,dns|unique:suppliers,email,' . $id . ',id,deleted_at,NULL';
        }
        return Validator::make($req->all(), $rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'email' => 'Email tidak valid',
            'numeric' => 'Kolom :attribute harus berupa angka',
        ], [
            'name' => 'nama',
            'telephone' => 'telepon',
            'phone' => 'handphone',
        ]);
    }

    // DataTable
    public function dataTable(Request $req)
    {
        try {
            // Query
            $data = Supplier::where('outlet_id', $req->outlet_id)->orderBy('created_at', 'DESC')->get();

            // DataTable
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'supplier';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('url', 'data', 'outlet_id'));
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Error Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get
    public function get(Request $req, $id)
    {
        try {
            // Query
            $supplier = Supplier::where([
                ['id', $id],
                ['outlet_id', $req->outlet_id]
            ])->first();
            // Return Response
            return response()->json($supplier);
        } catch (\Exception $e) {
            // Error Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Fetch
    public function fetch(Request $req)
    {
        try {
            // Query
            $data = Supplier::where([
                ['outlet_id', $req->outlet_id]
            ])->get();
            // Return Response
            return response()->json($data);
        } catch (\Exception $e) {
            // Error Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            // Insert Data
            $supplier = new Supplier;
            $supplier->outlet_id = $req->outlet_id;
            $supplier->name = $req->name;
            $supplier->email = $req->email;
            $supplier->telephone = $req->telephone;
            $supplier->phone = $req->phone;
            $supplier->address = $req->address;
            $supplier->description = $req->description;
            $supplier->save();

            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Supplier',
                'request' => $req->all(),
                'id' => $supplier->id,
            ], 200);
        } catch (\Exception $e) {
            // Error Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update
    public function update(Request $req, $id)
    {
        $validator = $this->validation($req, $id);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            // Update Data
            $supplier = Supplier::whereId($id)->first();
            $supplier->name = $req->name;
            $supplier->email = $req->email;
            $supplier->telephone = $req->telephone;
            $supplier->phone = $req->phone;
            $supplier->address = $req->address;
            $supplier->description = $req->description;
            $supplier->save();

            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Supplier',
                'request' => $req->all(),
                'id' => $supplier->id,
            ], 200);
        } catch (\Exception $e) {
            // Error Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Delete
    public function delete(Request $req, $id)
    {
        try {
            // Delete Data
            Supplier::whereId($id)->delete();
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Supplier',
                'request' => $req->all(),
            ], 200);
        } catch (\Exception $e) {
            // Error Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
