<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerTypeRequest;
use App\Models\CustomerType;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CustomerTypeController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = CustomerType::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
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
        $data = CustomerType::where('outlet_id', $req->outlet_id)->get();
        return response()->json($data);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = CustomerType::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // store
    public function store(CustomerTypeRequest $req)
    {
        $customerType = CustomerType::create($req->all());
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $customerType->id,
            'name' => $customerType->name
        ]);
    }

    // update
    public function update(CustomerTypeRequest $req, $id)
    {
        $customerType = CustomerType::find($id);
        if (!$customerType)
            return response()->make('', 204);
        $customerType->update($req->except('_method'));
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $customerType->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $data = CustomerType::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

}
