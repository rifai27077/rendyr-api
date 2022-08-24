<?php

namespace App\Http\Controllers;

use App\Jobs\SeedExpenseCategoryJob;
use App\Jobs\SeedOutletMenuAccessJob;
use App\Jobs\SeedOutletXUomJob;
use App\Models\OrderDetail;
use App\Models\Outlet;
use App\Models\Po;
use App\Models\ProductXProductMaterial;
use App\Models\Supplier;
use Illuminate\Support\Carbon;

class TestController extends Controller
{

    public function index()
    {
        $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
        $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

        $profit = 0;

        $order = OrderDetail::selectRaw('SUM(order_details.quantity) as sum_quantity')
            ->Join('products', 'products.id', '=', 'order_details.product_id')
            ->Join('orders', 'orders.id', '=', 'order_details.order_id')
            ->where('orders.workstate_id', 2)
            ->where('orders.outlet_id', 2)
            ->where('orders.deleted_at', null)
            ->groupBy('order_details.product_id')
            ->orderBy('products.id')
            ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
            ->get();

        $data = OrderDetail::selectRaw('*, product_x_product_material.total_unit_price / product_x_product_material.quantity as unit_price')
            ->Join('products', 'products.id', '=', 'order_details.product_id')
            // ->Join('product_materials', 'product_materials.id', '=', 'product_x_product_material.product_material_id')
            ->Join('orders', 'orders.id', '=', 'order_details.order_id')
            ->Join('product_x_product_material', 'product_x_product_material.product_id', '=', 'products.id')
            ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
            ->where('orders.workstate_id', 2)
            ->where('orders.outlet_id', 2)
            ->where('orders.deleted_at', null)
            ->groupBy('order_details.product_id')
            ->orderBy('products.id')
            ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
            ->get();

        foreach ($data as $key => $value) {
            $data[$key]->sum_quantity = $order[$key]->sum_quantity;

            // get supplier data
            $xMaterial = ProductXProductMaterial::where('product_id', $value->product_id)->first();
            $po = Po::where('product_material_id', $xMaterial->id)->get();


            $arrSupplier = [];
            foreach ($po as $i => $v) {
                if ($v->supplier_id != null) {
                    $supplier = Supplier::find($v->supplier_id);
                    array_push($arrSupplier, $supplier->name);
                }
            }

            $supplierName = implode(', ', $arrSupplier);

            $data[$key]->supplier = $supplierName;
        }

        foreach ($data as $key => $value) {
            $unit_price = intVal(round($value->unit_price));
            $income = $value->sales_price * $value->sum_quantity;
            $modal =   $unit_price * $value->sum_quantity;

            $profit += ($income - $modal);
        }

        $laba = [
            "laba" => $profit
        ];
        

        
    }

    public function getOutletDoesntHaveBilling()
    {
        $data = Outlet::select(
            'id',
            'company_id',
            'name',
            'store_type',
            'phone',
            'address',
            'interaction_status',
            'description',
        )
            ->with('owner:outlet_id,name,email,phone')
            ->doesntHave('billings');
        return response()->json(['query' => $data->toSql()]);
    }

    public function seedOutletMenuAccess()
    {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedOutletMenuAccessJob($outletId));
        }
        // for vendor
        dispatch(new SeedOutletMenuAccessJob(1));
        return response()->json('successfull');
    }

    public function seedExpenseCategory()
    {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedExpenseCategoryJob($outletId));
        }
        return response()->json('successfull');
    }

    public function seedOutletXUom()
    {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedOutletXUomJob($outletId));
        }
        return response()->json('successfull');
    }
}
