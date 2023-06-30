<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductCategoryController extends Controller
{
    public function index(Request $req)
    {
        $data = ProductCategory::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    public function fetch(Request $req)
    {
        $data = ProductCategory::select('id', 'name', 'description')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'like', "%$req->search%");
        return response()->json($data->get());
    }

    public function fetchPaging(Request $req)
    {
        $data = ProductCategory::select('id', 'name', 'description')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'like', "%$req->search%");
        $count = $data->count();        
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->orderBy('created_at', 'DESC')
                ->orderBy('name', 'ASC')
                ->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->orderBy('created_at', 'DESC')
                ->orderBy('name', 'ASC')
                ->get();
        }
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    public function fetchName(Request $req)
    {
        $data = ProductCategory::select('id', 'name')->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->get();
        return response()->json($data);
    }

    public function get($id)
    {
        $data = ProductCategory::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    public function store(ProductCategoryRequest $req)
    {
        $category = new ProductCategory;
        $category->outlet_id = $req->outlet_id;
        $category->name = $req->name;
        $category->description = $req->has('description') ? $req->description : '';
        $category->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $category->id,
            'name' => $category->name
        ]);
    }

    public function update(ProductCategoryRequest $req, $id)
    {
        $category = ProductCategory::find($id);
        if (!$category)
            return response()->make('', 204);
        $category->outlet_id = $req->outlet_id;
        $category->name = $req->name;
        $category->description = $req->has('description') ? $req->description : '';
        $category->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $category->id
        ]);
    }

    public function delete($id)
    {
        $data = ProductCategory::find($id);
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
