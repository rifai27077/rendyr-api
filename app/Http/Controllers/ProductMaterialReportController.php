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
        $data = SaleOrder::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            $query->where('is_retail', 0);
        });
        
        
            $data->whereBetween('so_date', [$dateStart,$dateEnd]);
        

            return DataTables::of($data)
            ->addColumn('name', function ($data) {
                return $data->productMaterial->name ?? '';
            })
            ->addColumn('unit_price', function ($data) {
                return 'Rp ' . number_format($data->unit_price);
            })
            ->editColumn('date', function ($data) {
                return date('d-m-Y', strtotime($data->so_date));
            })
            ->editColumn('quantity', function ($data) {
                return $data->quantity . ' ' . $data->productMaterial->uom->name;
            })
            ->editColumn('total_amount', function ($data) {
                return 'Rp ' . number_format($data->total_amount);
            })
            ->addColumn('customer_name', function ($data) {
                return $data->customer->name ?? '';
            })
            
            ->make(true);
                    
            // return DataTables::of($data)
            //          ->addIndexColumn()
            //          ->editColumn('date', function($data) {
            //              return date('d-m-Y', strtotime($data->updated_at));
            //          })
            //          ->addColumn('id', function($data) {
            //              return $data->id;
            //          })
            //          ->addColumn('name', function($data) {
            //              return $data->name;
            //          })
            //          ->addColumn('quantity', function($data) {
            //              return intval($data->quantity);
            //          })
            //          ->addColumn('unit_price', function($data) {
            //              return 'Rp ' . number_format(intval($data->unit_price));
            //          })
            //          ->make(true);
        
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
        $data = SaleOrder::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            $query->where('is_retail', 1);
        });
        $data->whereBetween('so_date', [$dateStart,$dateEnd]);
        
        return DataTables::of($data)
        ->addColumn('name', function ($data) {
            return $data->productMaterial->name ?? '';
        })
        ->addColumn('unit_price', function ($data) {
            return 'Rp ' . number_format($data->unit_price);
        })
        ->editColumn('date', function ($data) {
            return date('d-m-Y', strtotime($data->so_date));
        })
        ->editColumn('quantity', function ($data) {
            return $data->quantity . ' ' . $data->productMaterial->uom->name;
        })
        ->editColumn('total_amount', function ($data) {
            return 'Rp ' . number_format($data->total_amount);
        })
        ->addColumn('customer_name', function ($data) {
            return $data->customer->name ?? '';
        })
        
        ->make(true);
        
    }

}