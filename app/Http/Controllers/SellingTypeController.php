<?php

namespace App\Http\Controllers;

use App\Http\Requests\SellingTypeRequest;
use App\Models\SellingType;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SellingTypeController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        return DataTables::of(SellingType::orderBy('name'))
        ->addIndexColumn()
        ->editColumn('created_at', function($data) {
            return date('d-m-Y', strtotime($data->created_at));
        })
        ->orderColumn('name', function($query, $order) {
            $query->getQuery()->orders = [];
            $query->orderBy('name', $order);
        })
        ->make(true);
    }

    // get
    public function get($id)
    {
        $data = SellingType::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // fetch
    public function fetch()
    {
        $data = SellingType::all();
        return response()->json($data);
    }

    // store
    public function store(SellingTypeRequest $req)
    {
        $sellingType = SellingType::create($req->all());
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data',
            'id' => $sellingType->id
        ]);
    }

    // update
    public function update(SellingTypeRequest $req, $id)
    {
        $sellingType = SellingType::find($id);
        if (!$sellingType)
            return response()->make('', 204);
        $sellingType->update($req->except('_method'));
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data',
            'id' => $sellingType->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $sellingType = SellingType::find($id);
        if (!$sellingType)
            return response()->make('', 204);
        $sellingType->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data'
        ]);
    }

}
