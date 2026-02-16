<?php

namespace App\Http\Controllers;

use App\Helpers\UomConversionHelper;
use App\Http\Requests\VariantCategoryRequest;
use App\Models\VariantCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class VariantCategoryController extends Controller
{
    // material unit datatable
    public function getDataTable(Request $req)
    {
        $data = VariantCategory::query();

        if ($req->has('outlet_id') && $req->outlet_id != '')
            $data = $data->where('outlet_id', $req->outlet_id);

        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('unit_price', function ($data) {
                return number_format($data->unit_price, 2, ',', '.');
            })
            ->make(true);
    }

    public function getById($id)
    {
        $data = VariantCategory::with(['product:id,sales_price'])->find($id);
        if (!$data)
            return response()->make('', 204);

        return response()->json($data);
    }

    public function fetch(Request $req)
    {
        $data = VariantCategory::with(['product:id,sales_price'])->where('outlet_id', $req->outlet_id);

        if ($req->has('outlet_id') && $req->outlet_id != '')
            $data = $data->where('outlet_id', $req->outlet_id);

        $data = $data->get();

        return response()->json($data);
    }

    // fetch for android
    public function fetchAndroid(Request $req)
    {
        $data = VariantCategory::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'LIKE', "%$req->search%");
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->orderBy('id', 'DESC')
                ->orderBy('name', 'ASC')
                ->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->orderBy('id', 'DESC')
                ->orderBy('name', 'ASC')
                ->get();
        }
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    public function store(VariantCategoryRequest $req)
    {
        $product_price = DB::transaction(function () use ($req) {
            // Query Insert Data
            $product_price = new VariantCategory();
            $product_price->outlet_id = $req->outlet_id;
            $product_price->name = $req->name;
            $product_price->description = $req->description;
            $product_price->save();

            return $product_price;
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $product_price->id
        ]);
    }

    // update
    public function update(VariantCategoryRequest $req, $id)
    {
        $product_price = DB::transaction(function () use ($req, $id) {
            // Query Update Data
            $product_price = VariantCategory::find($id);
            if (!$product_price)
                return response()->make('', 204);
            $product_price->outlet_id = $req->outlet_id;
            $product_price->name = $req->name;
            $product_price->description = $req->description;
            $product_price->save();

            return $product_price;
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $product_price->id
        ]);
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $product_price = VariantCategory::find($id);
            if (!$product_price)
                return response()->make('', 204);
            $product_price->delete();

            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        });
    }
}
