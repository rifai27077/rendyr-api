<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\DataTables;

class ReportController extends Controller
{

    // Selling Report

    // index
    public function sellingIndex($id)
    {
        try{
            $data = OrderDetail::where('outlet_id',$id)->get();
            return DataTables::of($data)
            ->addIndexColumn()
            ->removeColumn('id')
            ->make(true);

        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);
        }
    }

    //Short by product
    public function sellingByProduct($id)
    {
        try{
            $data = OrderDetail::where('product_id',$id)->get();

            return response()->json($data,200);
        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);
        }
    }

    //short by period
    public function sellingByDate($startDate,$endDate)
    {
        try{
            $data = OrderDetail::whereBetween('created_at',[$startDate,$endDate]);

            return response()->json($data,200);
        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);
        }
    }

    // Product selling
     public function productType($id)
     {
        try{
            $data = ProductCategory::where('outlet_id',$id)->get();

            return response()->json($data,200);
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
     }
    
    public function product(request $req,$id)
    {
       try{
           $data = Product::where('outlet_id',$req->outlet_id)->where('product_category_id',$id);

           return response()->json($data,200);
       }catch(\Exception $e){
           return response()->json($e->getMessage(),500);
       }
    }
     



}