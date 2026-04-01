<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductVarianceRequest;
use App\Http\Resources\ProductVarianceResource;
use App\Http\Resources\ProductXProductVarianceResource;
use App\Models\ProductVariance;
use App\Models\ProductXProductVariance;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductVarianceController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = ProductVariance::with('variantCategory:id,name,description')->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // purpose select
        if ($req->has('purpose') && $req->purpose == 'select')
            $data = $data->whereDoesntHave('productXProductVariance', function (Builder $query) use ($req) {
                $query->where('product_id', $req->has('product_id') ? $req->product_id : 0);
            });

        if ($req->has('variant_category_id') && $req->variant_category_id != '') {
            $data = $data->where('variant_category_id', $req->variant_category_id);
        }
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('variant_category_name', function ($data) {
                return $data->variantCategory->name ?? '';
            })
            ->filterColumn('variant_category_name', function ($query, $keyword) {
                $query->whereHas('variantCategory', function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(name) LIKE ?', ["%" . strtolower($keyword) . "%"]);
                });
            })
            ->make(true);
    }

    // get
    public function get($id)
    {
        $data = ProductVariance::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = ProductVariance::with('variantCategory:id,name,description')->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->get();
        return response()->json(ProductVarianceResource::collection($data));
        // return response()->json($data);
    }

    // fetch for android
    public function fetchAndroid(Request $req)
    {
        $data = ProductVariance::with('variantCategory:id,name,description')->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        if ($req->has('product_id') && $req->product_id != '')
            $data = $data->whereDoesntHave('productXProductVariance', function (Builder $query) use ($req) {
                $query->where('product_id', $req->has('product_id') ? $req->product_id : 0);
            });
        if ($req->has('variant_category_id') && $req->variant_category_id != '')
            $data = $data->where('variant_category_id', $req->variant_category_id);
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'LIKE', "%$req->search%");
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
        return response()->json([
            'total_row' => $count,
            'data'      => ProductVarianceResource::collection($data),
        ]);
    }

    // fetch by product
    public function fetchByProduct(Request $req, $productId)
    {
        $data = ProductXProductVariance::with('productVariance:id,name,description', 'productVariance.variantCategory:id,name,description')->where('product_id', $productId)->get()->transform(function ($item) {
            $item->name = $item->productVariance->name ?? '';
            $item->description = $item->productVariance->description ?? '';
            return collect($item)->forget('product_variance');
        });
        // response
        return response()->json(ProductVarianceResource::collection($data));
    }

    // fetch by product for android
    public function fetchByProductAndroid(Request $req, $productId)
    {
        $data = ProductXProductVariance::select(
            'id',
            'product_id',
            'product_variance_id',
            'additional_price'
        )->with('productVariance:id,name,description,variant_category_id', 'productVariance.variantCategory')
            ->where('product_id', $productId);
        if ($req->has('search') && $req->search)
            $data = $data->where('name', 'LIKE', $req->search);
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->orderBy('created_at', 'DESC')
                ->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->orderBy('created_at', 'DESC')
                ->get();
        }
        // response
        return response()->json([
            'total_row' => $count,
            'data' => ProductXProductVarianceResource::collection($data),
            // 'data' => $data,
        ]);
    }

    // store
    public function store(ProductVarianceRequest $req)
    {
        $data = new ProductVariance;
        $data->outlet_id = $req->outlet_id;
        $data->variant_category_id = $req->has('variant_category_id') ? $req->variant_category_id : null;
        $data->name = $req->name;
        $data->description = $req->has('description') ? $req->description : '';
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data',
            'id' => $data->id
        ]);
    }

    // update
    public function update(ProductVarianceRequest $req, $id)
    {
        $data = ProductVariance::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->outlet_id = $req->outlet_id;
        $data->variant_category_id = $req->has('variant_category_id') ? $req->variant_category_id : null;
        $data->name = $req->name;
        $data->description = $req->has('description') ? $req->description : $data->description;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data',
            'id' => $data->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $productVariance = ProductVariance::with('productXProductVariance:id,product_variance_id')->find($id);
        if (!$productVariance)
            return response()->make('', 204);
        if ($productVariance->productXProductVariance->count() > 0)
            return response()->json([
                'title' => 'Pemberitahuan',
                'message' => 'Varian ini sudah dipakai produk, sehingga tidak bisa dihapus',
                'exception' => 'Cannot delete data, data already used'
            ], 422);
        $productVariance->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data'
        ]);
    }
}
