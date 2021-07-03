<?php

namespace App\Http\Controllers;


use App\Models\CashFlow;
use App\Models\Po;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Inventory;
use App\Models\SaleOrder;
// use GuzzleHttp\Psr7\Request;
// use Laravel\Lumen\Http\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ProductMaterialReportController extends Controller
{
    
    public function index(Request $req){
      

        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "thisDay"){
            $dateStart =Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

        }else if($req->date_type == "custom"){
            $dateStart =  $req->dateStart;
            $dateEnd = $req->dateEnd;
               
        }

        // $data = Inventory::selectRaw('product_materials.id, product_materials.name ,inventories.unit_price, inventories.quantity, inventories.updated_at')
        //     ->leftJoin('product_materials','product_materials.id','=','inventories.product_material_id')
        //     ->where('inventories.outlet_id',$req->id)
        //     ->whereBetween('inventories.updated_at',[$dateStart,$dateEnd])
        //     ->get();
        $data = SaleOrder::selectRaw('sale_orders.quantity,
                                    sale_orders.unit_price,
                                    sale_orders.total_amount,
                                    sale_orders.updated_at,
                                    product_materials.name')
                            ->Join('product_materials','product_materials.id','=','sale_orders.product_material_id')
                            ->where('is_bundle',0)
                            ->where('sale_orders.outlet_id',$req->id)
                            ->whereBetween('sale_orders.updated_at',[$dateStart,$dateEnd])
                            ->get();
                            dd($data);

            return DataTables::of($data)
                     ->addIndexColumn()
                     ->editColumn('date', function($data) {
                         return date('d-m-Y', strtotime($data->updated_at));
                     })
                     ->addColumn('id', function($data) {
                         return $data->id;
                     })
                     ->addColumn('name', function($data) {
                         return $data->name;
                     })
                     ->addColumn('quantity', function($data) {
                         return intval($data->quantity);
                     })
                     ->addColumn('unit_price', function($data) {
                         return 'Rp ' . number_format(intval($data->unit_price));
                     })
                     ->make(true);
        
    }

    public function product(Request $req){
      

        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "thisDay"){
            $dateStart =Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

        }else if($req->date_type == "custom"){
            $dateStart =  $req->dateStart;
            $dateEnd = $req->dateEnd;
               
        }

        // $data = Inventory::selectRaw('product_materials.id, product_materials.name ,inventories.unit_price, inventories.quantity, inventories.updated_at')
        //     ->leftJoin('product_materials','product_materials.id','=','inventories.product_material_id')
        //     ->where('inventories.outlet_id',$req->id)
        //     ->whereBetween('inventories.updated_at',[$dateStart,$dateEnd])
        //     ->get();
        $data = SaleOrder::selectRaw('sale_orders.quantity,
                                    sale_orders.unit_price,
                                    sale_orders.total_amount,
                                    sale_orders.updated_at
                                    product_materials.name')
                            ->leftJoin('product_materials','product_materials.id','=','sale_orders.product_material_id')
                            ->where('is_bundle',1)
                            ->where('sale_orders.outlet_id',$req->id)
                            ->whereBetween('sale_orders.updated_at',[$dateStart,$dateEnd])
                            ->get();

            return DataTables::of($data)
                     ->addIndexColumn()
                     ->editColumn('date', function($data) {
                         return date('d-m-Y', strtotime($data->updated_at));
                     })
                     ->addColumn('id', function($data) {
                         return $data->id;
                     })
                     ->addColumn('name', function($data) {
                         return $data->name;
                     })
                     ->addColumn('quantity', function($data) {
                         return intval($data->quantity);
                     })
                     ->addColumn('unit_price', function($data) {
                         return 'Rp ' . number_format(intval($data->unit_price));
                     })
                     ->make(true);
        
    }

}