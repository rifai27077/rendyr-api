<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\BankRequest;

class BankController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = new Bank;
        return DataTables::eloquent($data->orderBy('name', 'ASC'))
        ->addIndexColumn()
        ->editColumn('created_at', function($data) {
            return date('d-m-Y', strtotime($data->created_at));
        })
        ->make(true);
    }

    // fetch
    public function fetch()
    {
        $data = Bank::all();
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = Bank::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // store
    public function store(BankRequest $req)
    {
        $bank = Bank::create($req->all());
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $bank->id
        ]);
    }

    // update
    public function update(BankRequest $req, $id)
    {
        $data = Bank::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->update($req->except('_method'));
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $data->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $data = Bank::find($id);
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
