<?php

namespace App\Http\Controllers;

use App\Http\Requests\XenditPaymentMethodRequest;
use App\Models\XenditPaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class XenditPaymentMethodController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = new XenditPaymentMethod;
        return DataTables::eloquent($data->orderBy('payment_method_name'))
        ->addIndexColumn()
        ->editColumn('created_at', function($data) {
            return date('d-m-Y', strtotime($data->created_at));
        })
        ->make(true);
    }

    // fetch
    public function fetch()
    {
        $data = XenditPaymentMethod::all();
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = XenditPaymentMethod::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // store
    public function store(XenditPaymentMethodRequest $req)
    {
        $data = new XenditPaymentMethod;
        $data->payment_method_name = $req->payment_method_name;
        $data->url_image = $req->url_image;
        $data->category = $req->category;
        $data->code = $req->code;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $data->id
        ]);
    }

    // update
    public function update(XenditPaymentMethodRequest $req, $id)
    {
        $data = XenditPaymentMethod::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->payment_method_name = $req->payment_method_name;
        $data->url_image = $req->url_image;
        $data->category = $req->category;
        $data->code = $req->code;
        $data->save();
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
        $data = XenditPaymentMethod::find($id);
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
