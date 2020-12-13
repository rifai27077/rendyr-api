<?php

namespace App\Http\Controllers;


use App\Models\CashFlow;
use App\Models\Po;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\ExpenseCategory;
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

            $data = DB::select("SELECT B.id ,B.name ,A.quantity ,A.unit_price ,B.sales_price ,A.updated_at FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");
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
                         return $data->quantity;
                     })
                     ->addColumn('unit_price', function($data) {
                         return $data->unit_price;
                     })
                     ->addColumn('sales_price', function($data) {
                         return $data->sales_price;
                     })
                     ->make(true);
        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
            
            $data = DB::select("SELECT B.id ,B.name ,A.quantity ,A.unit_price ,B.sales_price ,A.updated_at FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");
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
                         return $data->quantity;
                     })
                     ->addColumn('unit_price', function($data) {
                         return $data->unit_price;
                     })
                     ->addColumn('sales_price', function($data) {
                         return $data->sales_price;
                     })
                     ->make(true);
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

            $data = DB::select("SELECT B.id ,B.name ,A.quantity ,A.unit_price ,B.sales_price ,A.updated_at FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");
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
                         return $data->quantity;
                     })
                     ->addColumn('unit_price', function($data) {
                         return $data->unit_price;
                     })
                     ->addColumn('sales_price', function($data) {
                         return $data->sales_price;
                     })
                     ->make(true);
        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');

            $data = DB::select("SELECT B.id ,B.name ,A.quantity ,A.unit_price ,B.sales_price ,A.updated_at FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");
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
                         return $data->quantity;
                     })
                     ->addColumn('unit_price', function($data) {
                         return $data->unit_price;
                     })
                     ->addColumn('sales_price', function($data) {
                         return $data->sales_price;
                     })
                     ->make(true);
        }else if($req->date_type == "custom"){
            // $dateStart =Carbon::parse($req->start)->startOfDay()->toDateTimeString();
            // $dateEnd =  Carbon::parse($req->end)->endOfDay()->toDateTimeString();
          
           

            $data = DB::select("SELECT B.id ,B.name ,A.quantity ,A.unit_price ,B.sales_price ,A.updated_at FROM `inventories` A INNER JOIN product_materials B on B.id = A.product_material_id WHERE A.outlet_id = $req->id AND A.updated_at BETWEEN '$dateStart' AND '$dateEnd' ");

          
            return DataTables::of($data)
                     ->addIndexColumn()
                     ->editColumn('date', function($data) {
                         return date('d-m-Y',strtotime($data->updated_at));
                     })
                     ->addColumn('id', function($data) {
                         return $data->id;
                     })
                     ->addColumn('name', function($data) {
                         return $data->name;
                     })
                     ->addColumn('quantity', function($data) {
                         return $data->quantity;
                     })
                     ->addColumn('unit_price', function($data) {
                         return $data->unit_price;
                     })
                     ->addColumn('sales_price', function($data) {
                         return $data->sales_price;
                     })
                     ->make(true);
        }
       
        
    }

   

   
}