<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromoRequest;
use App\Models\Promo;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{

    // get datatable
    public function datatable(Request $req)
    {
        $data = Promo::with('promoType:id,name')
            ->select('promos.*')
            ->where([
                ['promos.id', '!=', 1],
                ['promos.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ]);
        if ($req->has('startDate') && $req->startDate != '' && $req->has('endDate') && $req->endDate != '')
            $data = $data->whereDate('start_date', '>=', $req->startDate)
                ->whereDate('end_date', '<=', $req->endDate);
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('promos.end_date', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('valid_date', function ($data) {
                return date('d-m-Y', strtotime($data->start_date)) . " s/d " . date('d-m-Y', strtotime($data->end_date));
            })
            ->editColumn('display_amount', function ($data) {
                if ($data->is_percent == 1)
                    return ($data->amount * 100) . '%';
                else
                    return 'Rp ' . number_format($data->amount, 0, null, '.');
            })
            ->editColumn('is_expired', function ($data) {
                $endDate = date('Y-m-d', strtotime($data->end_date));
                $now = date('Y-m-d');
                if ($endDate < $now)
                    return 1;
                return 0;
            })
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = Promo::where('outlet_id', $req->outlet_id)->get();
        return response()->json($data);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = Promo::with('promoType')->find($id);
        if (!$data) {
            return response()->make('', 204);
        }
        $data->start_date_ymd = date('Y-m-d', strtotime($data->start_date));
        $data->end_date_ymd = date('Y-m-d', strtotime($data->end_date));
        if ($data->promoType) {
            $data->is_promo_type_deleted = $data->promoType->trashed();
        }
        // response
        return response()->json($data);
    }

    // product using this promo
    public function detail(Request $req, $id)
    {
        $data = new Product;
        $data = $data->selectImportant()
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->where('products.promo_id', $id);
        // search
        if ($req->has('search') && $req->search != '')
            $data = $data->where('products.name', 'like', "%$req->search%");
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('products.name');
        $data = $data
            ->with('productCategory:id,name')
            ->groupBy('products.id');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('display_sales_price', function ($data) {
                return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
            })
            ->make(true);
    }

    // chart
    public function getChartOrder(Request $req, $outletId)
    {
        $promo = Promo::where('outlet_id', $outletId)->where('name', '!=', 'Tidak Ada Promo')->get();
        $order = OrderDetail::selectRaw('count(*) as count_id, promo_id')
            ->whereIn('promo_id', $promo->pluck('id'))
            ->groupBy('promo_id')
            ->get();
        // response
        $data = [
            'value' => [],
            'data' => $order->pluck(
                'count_id',
                'promo_id'
            ),
            'categories' => $promo->pluck('name'),
            'promo_id' => $promo->pluck('id')
        ];
        return $data;
    }

    // chart
    public function getChartPrice(Request $req, $outletId)
    {
        $promo = Promo::where('outlet_id', $outletId)->where('name', '!=', 'Tidak Ada Promo')->get();
        $order = OrderDetail::selectRaw('SUM(promo_amount) as total_amount, promo_id')
            ->whereIn('promo_id', $promo->pluck('id'))
            ->groupBy('promo_id')
            ->get();
        // response
        $data = [
            'value' => [],
            'data' => $order->pluck(
                'total_amount',
                'promo_id'
            ),
            'categories' => $promo->pluck('name'),
            'promo_id' => $promo->pluck('id')
        ];
        return $data;
    }

    // store
    public function store(PromoRequest $req)
    {
        // insert
        $promo = new Promo;
        $promo->outlet_id = $req->outlet_id;
        if ($req->has('promo_type_id'))
            $promo->promo_type_id = $req->promo_type_id;
        $promo->name = $req->name;
        $promo->is_percent = $req->is_percent;
        if ($req->is_percent == 1) {
            $promoAmount = ($req->amount / 100);
        } else {
            $promoAmount = str_replace(['.', ','], ['', ''], $req->amount);
        }
        $promo->amount = $promoAmount;
        $promo->start_date = $req->start_date;
        $promo->end_date = $req->end_date;
        $promo->description = $req->has('description') ? $req->description : '';
        $promo->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $promo->id,
            'name' => $promo->name
        ]);
    }

    // update
    public function update(PromoRequest $req, $id)
    {
        $promo = Promo::find($id);
        if (!$promo)
            return response()->make('', 204);
        $promo->outlet_id = $req->outlet_id;
        if ($req->has('promo_type_id'))
            $promo->promo_type_id = $req->promo_type_id;
        $promo->name = $req->name;
        $promo->is_percent = $req->is_percent;
        if ($req->is_percent == 1) {
            $promoAmount = ($req->amount / 100);
        } else {
            $promoAmount = str_replace(['.', ','], ['', ''], $req->amount);
        }
        $promo->amount = $promoAmount;
        $promo->start_date = $req->start_date;
        $promo->end_date = $req->end_date;
        $promo->description = $req->has('description') ? $req->description : '';
        $promo->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $promo->id
        ]);
    }

    // delete
    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            // Delete Data
            $promo = Promo::find($id);
            if (!$promo)
                return response()->make('', 204);
            $promo->delete();
            // Update Product with this promo_id
            Product::where('promo_id', $id)->update([
                'promo_id' => null
            ]);
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        });
    }

    // add product to promo
    public function addProduct(Request $req, $id)
    {
        $productIds = collect(json_decode($req->products_id, true))->pluck('id');
        Product::whereIn('id', $productIds)->update([
            'promo_id' => $id
        ]);
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Produk!'
        ]);
    }

    // remove product from promo
    public function removeProduct(Request $req, $id)
    {
        $product = Product::find($req->product_id);
        if (!$product)
            return response()->make('', 204);
        $product->promo_id = null;
        $product->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Produk!'
        ]);
    }
}
