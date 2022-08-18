<?php

namespace App\Http\Controllers;

use App\Jobs\SeedExpenseCategoryJob;
use App\Jobs\SeedOutletMenuAccessJob;
use App\Jobs\SeedOutletXUomJob;
use App\Models\OrderDetail;
use App\Models\Outlet;

class TestController extends Controller
{

    public function index()
    {
        // return 'API TEST';
        $last_capital = 0;
        $data = OrderDetail::Join('products', 'products.id', '=', 'order_details.product_id')
                    ->Join('orders', 'orders.id', '=', 'order_details.order_id')
                    ->Join('product_categories', 'product_categories.id', '=', 'products.product_category_id')
                    ->where('orders.workstate_id', 2)
                    ->where('orders.outlet_id', 2)
                    ->where('orders.deleted_at', null)
                    // ->whereBetween('orders.transaction_date', [$dateStart, $dateEnd])
                    ->get();

                
                foreach ($data as $key => $val) {
                    $a = intVal($val->product->productXProductMaterials->first()->productMaterial->inventory->unit_price) ?? 0;
                    $last_capital += ($a * $val->quantity); 
                }
                return  $last_capital;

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

    public function seedExpenseCategory() {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedExpenseCategoryJob($outletId));
        }
        return response()->json('successfull');
    }

    public function seedOutletXUom() {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedOutletXUomJob($outletId));
        }
        return response()->json('successfull');
    }

}
