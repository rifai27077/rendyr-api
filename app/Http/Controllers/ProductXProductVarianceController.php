<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductXProductVarianceRequest;
use App\Http\Requests\UpdateProductVariancePriceRequest;
use App\Models\ProductXProductVariance;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductXProductVarianceController extends Controller
{

    // get by product id
    public function getByProductid(Request $req, $productId)
    {
        $data = ProductXProductVariance::with('productVariance:id,name')
            ->where('product_id', $productId)
            ->get()
            ->transform(function (ProductXProductVariance $item) {
                $item->variant_name = $item->productVariance->name ?? '';
                return $item;
            });
        // response
        return response()->json($data);
    }

    public function fetchByProductId(Request $req, $productId)
    {
        $data = ProductXProductVariance::with('productVariance:id,name')->where('product_id', $productId);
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
        $data = $data->transform(function (ProductXProductVariance $item) {
            $item->variant_name = $item->productVariance->name ?? '';
            return collect($item)->forget('product_variance');
        });
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // datatable by product id
    public function getDatatableByProductId(Request $req, $productId)
    {
        $data = ProductXProductVariance::with('productVariance:id,name')
            ->where([
                ['product_x_product_variance.product_id', $productId],
                ['product_x_product_variance.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ]);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('product_image', function (ProductXProductVariance $data) use ($req) {
                return $data->product->image ?? 'default-product.svg';
            })
            ->addColumn('product_name', function ($data) use ($req) {
                return $data->product->name ?? '';
            })
            ->make(true);
    }

    // store
    public function store(ProductXProductVarianceRequest $req)
    {
        $data = new ProductXProductVariance;
        $data->outlet_id = $req->outlet_id;
        $data->product_id = $req->product_id;
        $data->product_variance_id = $req->product_variance_id;
        $data->additional_price = $req->additional_price;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!'
        ]);
    }

    // update additional price
    public function updateAdditionalPrice(UpdateProductVariancePriceRequest $req)
    {
        $data = ProductXProductVariance::where([
            ['outlet_id', $req->outlet_id],
            ['product_id', $req->product_id],
            ['product_variance_id', $req->product_variance_id]
        ])->first();
        if (!$data)
            return response()->make('', 204);
        $data->additional_price = $req->additional_price;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!'
        ]);
    }

    // delete
    public function delete(Request $req)
    {
        $data = ProductXProductVariance::where([
            ['product_id', $req->has('product_id') ? $req->product_id : 0],
            ['product_variance_id', $req->has('product_variance_id') ? $req->product_variance_id : 0]
        ]);
        if (!$data)
            return response()->make('', 204);
        $data->forceDelete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }
}
