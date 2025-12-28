<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\ProductMaterial;
use App\Models\StockJournal;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Facades\DataTables;

class InventoryController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = Inventory::with('productMaterial:id,name,min_stock')->where('inventories.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->whereHas('productMaterial', function (Builder $productMaterial) use ($req) {
                // filter name
                if ($req->has('search') && $req->search != '')
                    $productMaterial = $productMaterial->where('name', 'LIKE', "%$req->search%");
                $productMaterial->whereHas('productXProductMaterial', function (Builder $productXProductMaterial) use ($req) {
                    $productXProductMaterial->whereHas('product', function (Builder $product) use ($req) {
                        // filter maintain_stock
                        if ($req->has('maintain_stock') && $req->maintain_stock != '')
                            $product->where('maintain_stock', $req->maintain_stock);
                    });
                });
            });
        $data = $data->orderBy('inventories.created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('stock_with_uom', function ($data) {
                if (fmod($data->quantity, 2) == 0.00) return intval($data->quantity) . ' ' . $data->uom->name;
                else return number_format($data->quantity, 2) . ' ' . $data->uom->name;
            })
            ->addColumn('minimal_stock', function ($data) {
                return $data->productMaterial->min_stock . ' ' . $data->uom->name ?? 'pcs';
            })
            ->addColumn('min_stock', function ($data) {
                return $data->productMaterial->min_stock ?? 1;
            })
            ->addColumn('unit_price', function ($data) {
                return 'Rp ' . number_format($data->unit_price, 0, null, '.');
            })
            ->addColumn('stock', function ($data) {
                return $data->quantity;
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->orderColumn('stock_with_uom', function ($query, $order) {
                $query->reorder('quantity', $order);
            })
            ->orderColumn('unit_price', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->reorder('unit_price', $order);
            })
            ->make(true);
    }

    // get
    public function get($id)
    {
        $data = Inventory::whereId($id)->has('productMaterial')->with('productMaterial')->with('productMaterial.uom')->first();
        return response()->json($data);
    }

    // fetch product material by outlet
    public function fetchProductByOutlet(Request $req)
    {
        $data = ProductMaterial::has('inventory')->with('inventory')->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->get();
        return response()->json($data);
    }

    // product / product material history datatable
    public function materialHistory(Request $req, $productMaterialId)
    {
        $data = StockJournal::with('productMaterial')
            ->with('productMaterial.uom')
            ->with(['saleOrder' => function ($query) use ($req) {
                $query
                    ->select('id', 'description')
                    ->where('outlet_id', $req->outlet_id);
            }])
            ->with(['po' => function ($query) use ($req) {
                $query
                    ->select('id', 'payment_method_id', 'description', 'unit_price', 'total_amount', 'amount', 'is_percent')
                    ->where('outlet_id', $req->outlet_id);
            }])
            ->where([
                ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['product_material_id', $productMaterialId],
                ['source_ref', '<', 2]
            ]);
        $lastId = StockJournal::select('id')->where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['product_material_id', $productMaterialId],
            ['source_ref', '<', 2]
        ])->orderBy('created_at', 'DESC')->first();
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('quantity', function ($data) {
                // TODO: fix error if data deleted
                if (fmod($data->quantity, 2) != 0.00) return number_format($data->quantity, 2, ",", ".") . ' ' . $data->productMaterial->uom->name;
                else return intval($data->quantity) . ' ' . $data->productMaterial->uom->name;
                // return $data->quantity;
                // return number_format($data->quantity, 2, ",", ".") . ' ' . $data->productMaterial->uom->name;
            })
            ->addColumn('quantity_only', function ($data) {
                if (fmod($data->quantity, 2) != 0.00) return number_format($data->quantity, 2, ",", ".");
                else return intval($data->quantity);
                // return $data->quantity;
            })
            ->addColumn('last_id', function ($data) use ($lastId) {
                if ($lastId) return $lastId->id;
                return $data->id;
            })
            ->addColumn('product_material_name', function ($data) {
                return $data->productMaterial->name ?? '';
            })
            ->addColumn('source_name', function ($data) {
                if ($data->source_ref == 0) return 'Pembelian Stok';
                else if ($data->source_ref == 1) return 'Pengeluaran Stok';
                else if ($data->source_ref == 2) return 'Kasir';
                else return '';
            })
            ->addColumn('note', function ($data) {
                return $data->po->description ?? 'Tidak ada catatan';
            })
            ->addColumn('status', function ($data) {
                return $data->in_out == 0 ? 'Masuk' : 'Keluar';
            })
            ->orderColumn('created_at', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('created_at', $order);
            })
            ->orderColumn('quantity', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('quantity', $order);
            })
            ->orderColumn('status', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('in_out', $order);
            })
            ->orderColumn('source_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('source_ref', $order);
            })
            ->orderColumn('reference_id', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('reference_id', $order);
            })
            ->make(true);
    }
}
