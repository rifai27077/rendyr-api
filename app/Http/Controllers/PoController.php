<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Models\Inventory;
use App\Models\Po;
use App\Models\Product;
use App\Models\ProductXProductMaterial;
use App\Models\StockJournal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Rules\QuantityIsDecimal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PoController extends Controller
{

    // Validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'supplier_id' => 'nullable',
            'product_material_id' => 'required|numeric|exists:App\Models\ProductMaterial,id',
            'po_date' => 'required|date',
            'po_number' => 'nullable',
            'quantity' => ['required', 'numeric', new QuantityIsDecimal($req->product_material_id)],
            'unit_price' => 'nullable',
            'total_price' => 'nullable'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'numeric' => 'Kolom :attribute harus berupa angka',
        ], [
            'product_material_id' => 'produk',
            'po_date' => 'tanggal',
            'quantity' => 'jumlah'
        ]);
    }


    public function getRecipeDataTable(Request $req)
    {
        try {
            $data = StockJournal::where('outlet_id', $req->outlet_id)->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            });
            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $data->whereIn('product_material_id', $product);
            }

            if ($req->status == 2) {

                $data->where('in_out', 0);
            } else if ($req->status == 3) {

                $data->where('in_out', 1);
            } else {
                $data;
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                // $data->WhereBetween('created_at', [$req->startDate, $req->endDate]);
                $data->whereDate('created_at', '>=', $req->startDate);

                $data->whereDate('created_at', '<=', $req->endDate);
            } else {
                $data->whereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d'));

                $data->whereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d'));
            }

            // Query Data
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'po';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('type', function ($data) {
                    return $data->productMaterial->is_retail == 0 ? 'Bahan Baku' : 'Material Produk';
                })
                ->addColumn('material_name', function ($data) {
                    return $data->productMaterial->name ?? '';
                })
                ->addColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->unit_price);
                })
                ->editColumn('dates', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('quantity', function ($data) {
                    return $data->quantity . ' ' . $data->productMaterial->uom->name ?? 'Pcs';
                })
                ->editColumn('total_amount', function ($data) {
                    $total_amount = $data->unit_price * $data->quantity;
                    return 'Rp ' . number_format($total_amount);
                })
                // ->addColumn('supplier_name', function ($data) {
                //     return $data->supplier->name ?? '';
                // })
                // ->addColumn('customer_name', function ($data) {
                //     return $data->customer->name ?? '';
                // })
                ->addColumn('types', function ($data) {
                    if ($data->in_out == 1) {
                        return "Out";
                    } else {
                        return "In";
                    }
                    // if( $data->customer_id == Null && $data->so_number == Null){
                    //     return "In";
                    // }else{
                    //     return "Out";
                    // }

                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
    // public function getRecipeDataTable(Request $req)
    // {
    //     try {
    //         $data = Po::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
    //             $query->where('is_retail', 0);
    //         });
    //         if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
    //             $data->whereBetween('po_date', [$req->startDate, $req->endDate]);
    //         }
    //         // Query Data
    //         return DataTables::of($data->get())
    //             ->addIndexColumn()
    //             ->addColumn('action', function ($data) use ($req) {
    //                 $url = 'po';
    //                 $outlet_id = $req->outlet_id;
    //                 return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
    //             })
    //             ->addColumn('type', function ($data) {
    //                 return $data->productMaterial->productXProductMaterial->product->is_retail == 0 ? 'Bahan Baku' : 'Material Produk';
    //             })
    //             ->addColumn('material_name', function ($data) {
    //                 return $data->productMaterial->name ?? '';
    //             })
    //             ->addColumn('unit_price', function ($data) {
    //                 return 'Rp ' . number_format($data->unit_price);
    //             })
    //             ->editColumn('po_date', function ($data) {
    //                 return date('d-m-Y', strtotime($data->po_date));
    //             })
    //             ->editColumn('quantity', function ($data) {
    //                 return $data->quantity . ' ' . $data->productMaterial->uom->name ?? 'Pcs';
    //             })
    //             ->editColumn('total_amount', function ($data) {
    //                 return 'Rp ' . number_format($data->total_amount);
    //             })
    //             ->addColumn('supplier_name', function ($data) {
    //                 return $data->supplier->name ?? '';
    //             })
    //             ->rawColumns(['action'])
    //             ->make(true);
    //     } catch (\Exception $e) {
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }

    // Sum Recipe
    public function getSumRecipe(Request $req)
    {
        if ($req->status == 2) {

            $in = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $in = $in->whereIn('product_material_id', $product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $in = $in->WhereDate('created_at', '>=', $req->startDate);
                $in = $in->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $in = $in->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $in = $in->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $in->whereIn('product_material_id', $product);
            }


            $in = $in->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('SUM(unit_price*quantity) as total_amount_in,SUM(quantity) as quantity_in, product_material_id')->where('in_out', 0)->get();

            $out = (object) [
                [
                    "total_amount_out" => "0",
                    "quantity_out" => "0",
                    "product_material_id" => ""
                ]

            ];



            //maxIn
            $maxIn = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $maxIn = $maxIn->WhereDate('created_at', '>=', $req->startDate);
                $maxIn = $maxIn->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $maxIn = $maxIn->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxIn = $maxIn->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxIn->whereIn('product_material_id', $product);
            }

            $maxIn = $maxIn->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MAX(quantity) as max_quantity_in, product_material_id')->where('in_out', 0)->first();

            if ($maxIn['product_material_id'] != null) {
                $maxIn['product_material_id'] = $maxIn->productMaterial->name;
            } else {
                $maxIn['product_material_id'] = "";
            }

            $maxOut = (array) [
                "max_quantity_out" => "0",
                "product_material_id" => ""
            ];



            // minIn
            $minIn = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $minIn = $minIn->WhereDate('created_at', '>=', $req->startDate);
                $minIn = $minIn->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $minIn = $minIn->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minIn = $minIn->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minIn->whereIn('product_material_id', $product);
            }

            $minIn = $minIn->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MIN(quantity) as min_quantity_in, product_material_id')->where('in_out', 0)->first();


            if ($minIn['product_material_id'] != null) {
                $minIn['product_material_id'] = $minIn->productMaterial->name;
            } else {
                $minIn['product_material_id'] = "";
            }

            $minOut = (array) [
                "min_quantity_out" => "0",
                "product_material_id" => ""
            ];
        } else if ($req->status == 3) {

            $out = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $out = $out->whereIn('product_material_id', $product);
                // dd($product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $out = $out->WhereDate('created_at', '>=', $req->startDate);
                $out = $out->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $out = $out->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $out->whereIn('product_material_id', $product);
            }

            $out = $out->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('SUM(unit_price*quantity) as total_amount_out,SUM(quantity) as quantity_out, product_material_id')->where('in_out', 1)->get();

            $in = (object) [
                [
                    "total_amount_in" => "0",
                    "quantity_in" => "0",
                    "product_material_id" => ""
                ]

            ];



            // maxOut
            $maxOut = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {

                $maxOut = $maxOut->WhereDate('created_at', '>=', $req->startDate);
                $maxOut = $maxOut->WhereDate('created_at', '<=', $req->endDate);
            } else {

                $maxOut = $maxOut->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxOut->whereIn('product_material_id', $product);
            }


            $maxOut = $maxOut->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MAX(quantity) as max_quantity_out, product_material_id')->where('in_out', 1)->first();



            if ($maxOut['product_material_id'] != null) {
                $maxOut['product_material_id'] = $maxOut->productMaterial->name;
            } else {
                $maxOut['product_material_id'] = "";
            }

            $maxIn = (array) [
                "max_quantity_in" => "0",
                "product_material_id" => ""
            ];

            // minOut


            $minOut = StockJournal::where('outlet_id', $req->outlet_id);


            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {

                $minOut = $minOut->WhereDate('created_at', '>=', $req->startDate);
                $minOut = $minOut->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $minOut = $minOut->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minOut->whereIn('product_material_id', $product);
            }


            $minOut = $minOut->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MIN(quantity) as min_quantity_out, product_material_id')->where('in_out', 1)->first();


            if ($minOut['product_material_id'] != null) {
                $minOut['product_material_id'] = $minOut->productMaterial->name;
            } else {
                $minOut['product_material_id'] = "";
            }

            $minIn = (array) [
                "min_quantity_in" => "0",
                "product_material_id" => ""
            ];
        } else {

            // in out

            $in = StockJournal::where('outlet_id', $req->outlet_id);

            $out = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $in = $in->whereIn('product_material_id', $product);
                $out = $out->whereIn('product_material_id', $product);
                // dd($product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $in = $in->WhereDate('created_at', '>=', $req->startDate);
                $in = $in->WhereDate('created_at', '<=', $req->endDate);
                $out = $out->WhereDate('created_at', '>=', $req->startDate);
                $out = $out->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $in = $in->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $in = $in->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $in->whereIn('product_material_id', $product);
                $out->whereIn('product_material_id', $product);
            }

            $in = $in->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('SUM(unit_price*quantity) as total_amount_in,SUM(quantity) as quantity_in, product_material_id')->where('in_out', 0)->get();

            $out = $out->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('SUM(unit_price*quantity) as total_amount_out,SUM(quantity) as quantity_out, product_material_id')->where('in_out', 1)->get();



            // max in out
            $maxIn = StockJournal::where('outlet_id', $req->outlet_id);

            $maxOut = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $maxIn = $maxIn->WhereDate('created_at', '>=', $req->startDate);
                $maxIn = $maxIn->WhereDate('created_at', '<=', $req->endDate);
                $maxOut = $maxOut->WhereDate('created_at', '>=', $req->startDate);
                $maxOut = $maxOut->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $maxIn = $maxIn->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxIn = $maxIn->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxIn->whereIn('product_material_id', $product);
                $maxOut->whereIn('product_material_id', $product);
            }


            $maxIn = $maxIn->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MAX(quantity) as max_quantity_in, product_material_id')->where('in_out', 0)->first();

            $maxOut = $maxOut->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MAX(quantity) as max_quantity_out, product_material_id')->where('in_out', 1)->first();

            // dd($maxIn['product_material_id']);
            if ($maxIn['product_material_id'] != null) {
                $maxIn['product_material_id'] = $maxIn->productMaterial->name;
            } else {
                $maxIn['product_material_id'] = "";
            }

            if ($maxOut['product_material_id'] != null) {
                $maxOut['product_material_id'] = $maxOut->productMaterial->name;
            } else {
                $maxOut['product_material_id'] = "";
            }

            // min in out

            $minIn = StockJournal::where('outlet_id', $req->outlet_id);

            $minOut = StockJournal::where('outlet_id', $req->outlet_id);


            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $minIn = $minIn->WhereDate('created_at', '>=', $req->startDate);
                $minIn = $minIn->WhereDate('created_at', '<=', $req->endDate);
                $minOut = $minOut->WhereDate('created_at', '>=', $req->startDate);
                $minOut = $minOut->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $minIn = $minIn->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minIn = $minIn->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minIn->whereIn('product_material_id', $product);
                $minOut->whereIn('product_material_id', $product);
            }

            $minIn = $minIn->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MIN(quantity) as min_quantity_in, product_material_id')->where('in_out', 0)->first();

            $minOut = $minOut->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MIN(quantity) as min_quantity_out, product_material_id')->where('in_out', 1)->first();

            if ($minIn['product_material_id'] != null) {
                $minIn['product_material_id'] = $maxIn->productMaterial->name;
            } else {
                $minIn['product_material_id'] = "";
            }

            if ($maxOut['product_material_id'] != null) {
                $minOut['product_material_id'] = $maxOut->productMaterial->name;
            } else {
                $minOut['product_material_id'] = "";
            }
        }


        // max quantity
        // check in or out selected
        // $maxIn = StockJournal::where('outlet_id', $req->outlet_id);

        // $maxOut = StockJournal::where('outlet_id', $req->outlet_id);

        // if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
        //     $maxIn = $maxIn->WhereDate('created_at','>=', $req->startDate);
        //     $maxIn = $maxIn->WhereDate('created_at','<=', $req->endDate);
        //     $maxOut = $maxOut->WhereDate('created_at','>=', $req->startDate);
        //     $maxOut = $maxOut->WhereDate('created_at','<=', $req->endDate);
        // }else{
        //     $maxIn = $maxIn->WhereDate('created_at','>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
        //     $maxIn = $maxIn->WhereDate('created_at','<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        //     $maxOut = $maxOut->WhereDate('created_at','>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
        //     $maxOut = $maxOut->WhereDate('created_at','<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        // }

        // $maxIn = $maxIn->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
        //     $query->where('is_retail', 1);
        // })->selectRaw('MAX(quantity) as max_quantity_in, product_material_id')->where('in_out',0)->first();

        // $maxOut = $maxOut->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
        //     $query->where('is_retail', 1);
        // })->selectRaw('MAX(quantity) as max_quantity_out, product_material_id')->where('in_out',1)->first();

        // // dd($maxIn['product_material_id']);
        // if($maxIn['product_material_id'] != null){
        //     $maxIn['product_material_id'] = $maxIn->productMaterial->name;

        // }else{
        //     $maxIn['product_material_id'] = "";
        // }

        // if($maxOut['product_material_id'] != null){
        //     $maxOut['product_material_id'] = $maxOut->productMaterial->name;

        // }else{
        //     $maxOut['product_material_id'] ="";
        // }



        // min quantity
        // $minIn = StockJournal::where('outlet_id', $req->outlet_id);

        // $minOut = StockJournal::where('outlet_id', $req->outlet_id);


        // if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
        //     $minIn = $minIn->WhereDate('created_at','>=', $req->startDate);
        //     $minIn = $minIn->WhereDate('created_at','<=', $req->endDate);
        //     $minOut = $minOut->WhereDate('created_at','>=', $req->startDate);
        //     $minOut = $minOut->WhereDate('created_at','<=', $req->endDate);
        // }else{
        //     $minIn = $minIn->WhereDate('created_at','>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
        //     $minIn = $minIn->WhereDate('created_at','<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        //     $minOut = $minOut->WhereDate('created_at','>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
        //     $minOut = $minOut->WhereDate('created_at','<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        // }

        // $minIn = $minIn->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
        //     $query->where('is_retail', 1);
        // })->selectRaw('MIN(quantity) as min_quantity_in, product_material_id')->where('in_out',0)->first();

        // $minOut = $minOut->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
        //     $query->where('is_retail', 1);
        // })->selectRaw('MIN(quantity) as min_quantity_out, product_material_id')->where('in_out',1)->first();

        //  if($minIn['product_material_id'] != null){
        //     $minIn['product_material_id'] = $maxIn->productMaterial->name;


        // }else{
        //     $minIn['product_material_id'] = "";
        // }

        // if($maxOut['product_material_id'] != null){
        //     $minOut['product_material_id'] = $maxOut->productMaterial->name;

        // }else{
        //     $minOut['product_material_id'] = "";
        // }

        $data = [];
        array_push($data, $in, $out, $maxIn, $minIn, $maxOut, $minOut);

        return response()->json($data);
    }
    // public function getSumRecipe(Request $req)
    // {
    //     $data = Po::selectRaw('SUM(total_amount) as total_amount')->where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
    //         $query->where('is_retail', 0);
    //     });
    //     if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
    //         $data->whereBetween('po_date', [$req->startDate, $req->endDate]);
    //     }
    //     return response()->json($data->get());
    // }

    // Get Datatable
    public function getMaterialDataTable(Request $req)
    {
        try {
            // $data = Po::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            //     $query->where('is_retail', 1);
            // });

            $data = StockJournal::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            });
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $data->whereIn('product_material_id', $product);
            }

            if ($req->status == 2) {
                $data->where('in_out', 0);
            } else if ($req->status == 3) {
                $data->where('in_out', 1);
            } else {
                $data;
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                // $data->WhereBetween('created_at', [$req->startDate, $req->endDate]);
                $data->whereDate('created_at', '>=', $req->startDate);

                $data->whereDate('created_at', '<=', $req->endDate);
            } else {
                $data->whereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d'));

                $data->whereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d'));
            }
            // if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            //     // $data->WhereDate('created_at', [$req->startDate, $req->endDate]);
            //     $data->whereDate('created_at', '>=', $req->startDate);

            //     $data->whereDate('created_at', '<=', $req->endDate);
            // }else{

            //         $data->whereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d'));

            //         $data->whereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d'));

            // }


            // if($req->status == 1){
            //     $po = Po::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            //         $query->where('is_retail', 1);
            //     })->selectRaw('id,po.product_material_id ,supplier_id , Null as customer_id,po.quantity,po.unit_price,po.total_amount,po.created_at as dates,Null as so_number');

            //     $data = SaleOrder::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            //         $query->where('is_retail', 1);
            //     })->selectRaw('id,sale_orders.product_material_id,Null as suplier_id,customer_id as customer_id,sale_orders.quantity,sale_orders.unit_price,sale_orders.total_amount,so_date as dates,so_number');

            //     if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            //         $po->whereBetween('created_at', [$req->startDate, $req->endDate]);
            //         $data->WhereBetween('so_date', [$req->startDate, $req->endDate]);
            //     }

            //     $data->unionAll($po);
            // }else if($req->status == 2){

            //     $data = Po::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            //         $query->where('is_retail', 1);
            //     })->selectRaw('id,po.product_material_id ,supplier_id , Null as customer_id,po.quantity,po.unit_price,po.total_amount,po.created_at as dates,Null as so_number');

            //     if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            //         $data->WhereBetween('created_at', [$req->startDate, $req->endDate]);
            //     }
            // }else if($req->status == 3){

            //     $data = SaleOrder::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            //         $query->where('is_retail', 1);
            //     })->selectRaw('id,sale_orders.product_material_id,Null as suplier_id,customer_id as customer_id,sale_orders.quantity,sale_orders.unit_price,sale_orders.total_amount,so_date as dates,so_number');

            //     if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            //         $data->WhereBetween('so_date', [$req->startDate, $req->endDate]);
            //     }
            // }else{
            //     $po = Po::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            //         $query->where('is_retail', 1);
            //     })->selectRaw('id,po.product_material_id ,supplier_id , Null as customer_id,po.quantity,po.unit_price,po.total_amount,po.created_at as dates,Null as so_number');

            //     $data = SaleOrder::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            //         $query->where('is_retail', 1);
            //     })->selectRaw('id,sale_orders.product_material_id,Null as suplier_id,customer_id as customer_id,sale_orders.quantity,sale_orders.unit_price,sale_orders.total_amount,so_date as dates,so_number');

            //     if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            //         $po->whereBetween('created_at', [$req->startDate, $req->endDate]);
            //         $data->WhereBetween('so_date', [$req->startDate, $req->endDate]);
            //     }

            //     $data->unionAll($po);
            // }

            // if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            //     $po->whereBetween('created_at', [$req->startDate, $req->endDate]);
            //     $data->WhereBetween('so_date', [$req->startDate, $req->endDate]);
            // }
            // dd($data->get());
            // Query Data
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'po';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('type', function ($data) {
                    return $data->productMaterial->productXProductMaterial->product->is_retail == 0 ? 'Bahan Baku' : 'Material Produk';
                })
                ->addColumn('material_name', function ($data) {
                    return $data->productMaterial->name ?? '';
                })
                ->addColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->unit_price);
                })
                ->editColumn('dates', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('quantity', function ($data) {
                    return $data->quantity . ' ' . $data->productMaterial->uom->name ?? 'Pcs';
                })
                ->editColumn('po_number', function ($data) {
                    return $data->po->po_number ?? '';
                })
                ->editColumn('description', function ($data) {
                    return $data->description ?? '';
                })
                ->editColumn('total_amount', function ($data) {
                    $total_amount = $data->unit_price * $data->quantity;
                    return 'Rp ' . number_format($total_amount);
                })
                // ->addColumn('supplier_name', function ($data) {
                //     return $data->supplier->name ?? '';
                // })
                // ->addColumn('customer_name', function ($data) {
                //     return $data->customer->name ?? '';
                // })
                ->addColumn('types', function ($data) {
                    if ($data->in_out == 1) {
                        return "Out";
                    } else {
                        return "In";
                    }
                    // if( $data->customer_id == Null && $data->so_number == Null){
                    //     return "In";
                    // }else{
                    //     return "Out";
                    // }

                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
    // public function getMaterialDataTable(Request $req)
    // {
    //     try {
    //         $data = Po::where('outlet_id', $req->outlet_id)->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
    //             $query->where('is_retail', 1);
    //         });
    //         if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
    //             $data->whereBetween('po_date', [$req->startDate, $req->endDate]);
    //         }
    //         // Query Data
    //         return DataTables::of($data->get())
    //             ->addIndexColumn()
    //             ->addColumn('action', function ($data) use ($req) {
    //                 $url = 'po';
    //                 $outlet_id = $req->outlet_id;
    //                 return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
    //             })
    //             ->addColumn('type', function ($data) {
    //                 return $data->productMaterial->productXProductMaterial->product->is_retail == 0 ? 'Bahan Baku' : 'Material Produk';
    //             })
    //             ->addColumn('material_name', function ($data) {
    //                 return $data->productMaterial->name ?? '';
    //             })
    //             ->addColumn('unit_price', function ($data) {
    //                 return 'Rp ' . number_format($data->unit_price);
    //             })
    //             ->editColumn('po_date', function ($data) {
    //                 return date('d-m-Y', strtotime($data->po_date));
    //             })
    //             ->editColumn('quantity', function ($data) {
    //                 return $data->quantity . ' ' . $data->productMaterial->uom->name ?? 'Pcs';
    //             })
    //             ->editColumn('total_amount', function ($data) {
    //                 return 'Rp ' . number_format($data->total_amount);
    //             })
    //             ->addColumn('supplier_name', function ($data) {
    //                 return $data->supplier->name ?? '';
    //             })
    //             ->rawColumns(['action'])
    //             ->make(true);
    //     } catch (\Exception $e) {
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }

    // Sum Material
    public function getSumMaterial(Request $req)
    {
        // sum and quantity
        // check in or out selected
        if ($req->status == 2) {

            $in = StockJournal::where('outlet_id', $req->outlet_id);

            // check by product
            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $in = $in->whereIn('product_material_id', $product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $in = $in->WhereDate('created_at', '>=', $req->startDate);
                $in = $in->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $in = $in->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $in = $in->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            // if ($req->has('product') && $req->product != '') {
            //     // dd($req->product);
            //     $product = json_decode($req->product);
            //     $in->whereIn('product_material_id', $product);
            // }


            $in = $in->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('SUM(unit_price*quantity) as total_amount_in,SUM(quantity) as quantity_in, product_material_id')->where('in_out', 0)->get();

            $out = (object) [
                [
                    "total_amount_out" => "0",
                    "quantity_out" => "0",
                    "product_material_id" => ""
                ]

            ];



            //maxIn
            $maxIn = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $maxIn = $maxIn->WhereDate('created_at', '>=', $req->startDate);
                $maxIn = $maxIn->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $maxIn = $maxIn->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxIn = $maxIn->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxIn->whereIn('product_material_id', $product);
            }

            $maxIn = $maxIn->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('MAX(quantity) as max_quantity_in, product_material_id')->where('in_out', 0)->first();

            if ($maxIn['product_material_id'] != null) {
                $maxIn['product_material_id'] = $maxIn->productMaterial->name;
            } else {
                $maxIn['product_material_id'] = "";
            }

            $maxOut = (array) [
                "max_quantity_out" => "0",
                "product_material_id" => ""
            ];



            // minIn
            $minIn = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $minIn = $minIn->WhereDate('created_at', '>=', $req->startDate);
                $minIn = $minIn->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $minIn = $minIn->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minIn = $minIn->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minIn->whereIn('product_material_id', $product);
            }

            $minIn = $minIn->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('MIN(quantity) as min_quantity_in, product_material_id')->where('in_out', 0)->first();


            if ($minIn['product_material_id'] != null) {
                $minIn['product_material_id'] = $minIn->productMaterial->name;
            } else {
                $minIn['product_material_id'] = "";
            }

            $minOut = (array) [
                "min_quantity_out" => "0",
                "product_material_id" => ""
            ];
        } else if ($req->status == 3) {

            $out = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $out = $out->whereIn('product_material_id', $product);
                // dd($product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $out = $out->WhereDate('created_at', '>=', $req->startDate);
                $out = $out->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $out = $out->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $out->whereIn('product_material_id', $product);
            }

            $out = $out->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('SUM(unit_price*quantity) as total_amount_out,SUM(quantity) as quantity_out, product_material_id')->where('in_out', 1)->get();

            $in = (object) [
                [
                    "total_amount_in" => "0",
                    "quantity_in" => "0",
                    "product_material_id" => ""
                ]

            ];



            // maxOut
            $maxOut = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {

                $maxOut = $maxOut->WhereDate('created_at', '>=', $req->startDate);
                $maxOut = $maxOut->WhereDate('created_at', '<=', $req->endDate);
            } else {

                $maxOut = $maxOut->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxOut->whereIn('product_material_id', $product);
            }


            $maxOut = $maxOut->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('MAX(quantity) as max_quantity_out, product_material_id')->where('in_out', 1)->first();



            if ($maxOut['product_material_id'] != null) {
                $maxOut['product_material_id'] = $maxOut->productMaterial->name;
            } else {
                $maxOut['product_material_id'] = "";
            }

            $maxIn = (array) [
                "max_quantity_in" => "0",
                "product_material_id" => ""
            ];

            // minOut


            $minOut = StockJournal::where('outlet_id', $req->outlet_id);


            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {

                $minOut = $minOut->WhereDate('created_at', '>=', $req->startDate);
                $minOut = $minOut->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $minOut = $minOut->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minOut->whereIn('product_material_id', $product);
            }


            $minOut = $minOut->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('MIN(quantity) as min_quantity_out, product_material_id')->where('in_out', 1)->first();


            if ($minOut['product_material_id'] != null) {
                $minOut['product_material_id'] = $minOut->productMaterial->name;
            } else {
                $minOut['product_material_id'] = "";
            }

            $minIn = (array) [
                "min_quantity_in" => "0",
                "product_material_id" => ""
            ];
        } else {

            // in out

            $in = StockJournal::where('outlet_id', $req->outlet_id);

            $out = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $in = $in->whereIn('product_material_id', $product);
                $out = $out->whereIn('product_material_id', $product);
                // dd($product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $in = $in->WhereDate('created_at', '>=', $req->startDate);
                $in = $in->WhereDate('created_at', '<=', $req->endDate);
                $out = $out->WhereDate('created_at', '>=', $req->startDate);
                $out = $out->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $in = $in->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $in = $in->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $in->whereIn('product_material_id', $product);
                $out->whereIn('product_material_id', $product);
            }

            $in = $in->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('SUM(unit_price*quantity) as total_amount_in,SUM(quantity) as quantity_in, product_material_id')->where('in_out', 0)->get();

            $out = $out->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('SUM(unit_price*quantity) as total_amount_out,SUM(quantity) as quantity_out, product_material_id')->where('in_out', 1)->get();



            // max in out
            $maxIn = StockJournal::where('outlet_id', $req->outlet_id);

            $maxOut = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $maxIn = $maxIn->WhereDate('created_at', '>=', $req->startDate);
                $maxIn = $maxIn->WhereDate('created_at', '<=', $req->endDate);
                $maxOut = $maxOut->WhereDate('created_at', '>=', $req->startDate);
                $maxOut = $maxOut->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $maxIn = $maxIn->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxIn = $maxIn->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxIn->whereIn('product_material_id', $product);
                $maxOut->whereIn('product_material_id', $product);
            }


            $maxIn = $maxIn->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('MAX(quantity) as max_quantity_in, product_material_id')->where('in_out', 0)->first();

            $maxOut = $maxOut->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('MAX(quantity) as max_quantity_out, product_material_id')->where('in_out', 1)->first();

            // dd($maxIn['product_material_id']);
            if ($maxIn['product_material_id'] != null) {
                $maxIn['product_material_id'] = $maxIn->productMaterial->name;
            } else {
                $maxIn['product_material_id'] = "";
            }

            if ($maxOut['product_material_id'] != null) {
                $maxOut['product_material_id'] = $maxOut->productMaterial->name;
            } else {
                $maxOut['product_material_id'] = "";
            }

            // min in out

            $minIn = StockJournal::where('outlet_id', $req->outlet_id);

            $minOut = StockJournal::where('outlet_id', $req->outlet_id);


            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $minIn = $minIn->WhereDate('created_at', '>=', $req->startDate);
                $minIn = $minIn->WhereDate('created_at', '<=', $req->endDate);
                $minOut = $minOut->WhereDate('created_at', '>=', $req->startDate);
                $minOut = $minOut->WhereDate('created_at', '<=', $req->endDate);
            } else {
                $minIn = $minIn->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minIn = $minIn->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('created_at', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('created_at', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minIn->whereIn('product_material_id', $product);
                $minOut->whereIn('product_material_id', $product);
            }

            $minIn = $minIn->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('MIN(quantity) as min_quantity_in, product_material_id')->where('in_out', 0)->first();

            $minOut = $minOut->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                $query->where('is_retail', 1);
            })->selectRaw('MIN(quantity) as min_quantity_out, product_material_id')->where('in_out', 1)->first();

            if ($minIn['product_material_id'] != null) {
                $minIn['product_material_id'] = $maxIn->productMaterial->name;
            } else {
                $minIn['product_material_id'] = "";
            }

            if ($maxOut['product_material_id'] != null) {
                $minOut['product_material_id'] = $maxOut->productMaterial->name;
            } else {
                $minOut['product_material_id'] = "";
            }
        }


        // max quantity
        // check in or out selected
        // $maxIn = StockJournal::where('outlet_id', $req->outlet_id);

        // $maxOut = StockJournal::where('outlet_id', $req->outlet_id);

        // if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
        //     $maxIn = $maxIn->WhereDate('created_at','>=', $req->startDate);
        //     $maxIn = $maxIn->WhereDate('created_at','<=', $req->endDate);
        //     $maxOut = $maxOut->WhereDate('created_at','>=', $req->startDate);
        //     $maxOut = $maxOut->WhereDate('created_at','<=', $req->endDate);
        // }else{
        //     $maxIn = $maxIn->WhereDate('created_at','>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
        //     $maxIn = $maxIn->WhereDate('created_at','<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        //     $maxOut = $maxOut->WhereDate('created_at','>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
        //     $maxOut = $maxOut->WhereDate('created_at','<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        // }

        // $maxIn = $maxIn->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
        //     $query->where('is_retail', 1);
        // })->selectRaw('MAX(quantity) as max_quantity_in, product_material_id')->where('in_out',0)->first();

        // $maxOut = $maxOut->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
        //     $query->where('is_retail', 1);
        // })->selectRaw('MAX(quantity) as max_quantity_out, product_material_id')->where('in_out',1)->first();

        // // dd($maxIn['product_material_id']);
        // if($maxIn['product_material_id'] != null){
        //     $maxIn['product_material_id'] = $maxIn->productMaterial->name;

        // }else{
        //     $maxIn['product_material_id'] = "";
        // }

        // if($maxOut['product_material_id'] != null){
        //     $maxOut['product_material_id'] = $maxOut->productMaterial->name;

        // }else{
        //     $maxOut['product_material_id'] ="";
        // }



        // min quantity
        // $minIn = StockJournal::where('outlet_id', $req->outlet_id);

        // $minOut = StockJournal::where('outlet_id', $req->outlet_id);


        // if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
        //     $minIn = $minIn->WhereDate('created_at','>=', $req->startDate);
        //     $minIn = $minIn->WhereDate('created_at','<=', $req->endDate);
        //     $minOut = $minOut->WhereDate('created_at','>=', $req->startDate);
        //     $minOut = $minOut->WhereDate('created_at','<=', $req->endDate);
        // }else{
        //     $minIn = $minIn->WhereDate('created_at','>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
        //     $minIn = $minIn->WhereDate('created_at','<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        //     $minOut = $minOut->WhereDate('created_at','>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
        //     $minOut = $minOut->WhereDate('created_at','<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        // }

        // $minIn = $minIn->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
        //     $query->where('is_retail', 1);
        // })->selectRaw('MIN(quantity) as min_quantity_in, product_material_id')->where('in_out',0)->first();

        // $minOut = $minOut->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
        //     $query->where('is_retail', 1);
        // })->selectRaw('MIN(quantity) as min_quantity_out, product_material_id')->where('in_out',1)->first();

        //  if($minIn['product_material_id'] != null){
        //     $minIn['product_material_id'] = $maxIn->productMaterial->name;


        // }else{
        //     $minIn['product_material_id'] = "";
        // }

        // if($maxOut['product_material_id'] != null){
        //     $minOut['product_material_id'] = $maxOut->productMaterial->name;

        // }else{
        //     $minOut['product_material_id'] = "";
        // }

        $data = [];
        array_push($data, $in, $out, $maxIn, $minIn, $maxOut, $minOut);

        return response()->json($data);
    }

    public function getByPoNumber(Request $req, $poNumber)
    {
        try {
            $data = Po::where([
                ['po_number', $poNumber],
                ['outlet_id', $req->outlet_id]
            ]);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            $data = $data->get();
            // Query Data
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'product-material';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->editColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->unit_price, 0, null, '.');
                })
                ->editColumn('po_date', function ($data) {
                    return Carbon::parse($data->po_date)->format('d-m-Y');
                })
                ->addColumn('product_material_name', function ($data) {
                    return $data->productMaterial->name ?? '';
                })
                ->addColumn('supplier_name', function ($data) {
                    return $data->supplier->name ?? '';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getByReferenceId(Request $req, $referenceId)
    {
        try {
            $data = Po::where([
                ['id', $referenceId],
                ['outlet_id', $req->outlet_id]
            ]);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            $data = $data->get();
            // Query Data
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'product-material';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->editColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->unit_price, 0, null, '.');
                })
                ->editColumn('po_date', function ($data) {
                    return Carbon::parse($data->po_date)->format('d-m-Y');
                })
                ->addColumn('product_material_name', function ($data) {
                    return $data->productMaterial->name ?? '';
                })
                ->addColumn('supplier_name', function ($data) {
                    return $data->supplier->name ?? '';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {
            // Query Data
            $data = Po::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->with('productMaterial', 'productMaterial.uom', 'supplier', 'productMaterial.productThroughProductXProductMaterial:image')->first();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Product for Select Option - Update Page
    public function fetchProduct()
    {
        try {
            // Query Data
            $data = Product::has('inventory')->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);
        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Berhasil
        try {
            $po = DB::transaction(function () use ($req) {
                // Query Insert Data
                $po = new Po;
                $po->outlet_id = $req->outlet_id;
                $po->supplier_id = $req->has('supplier_id') ? $req->supplier_id : null;
                $po->product_material_id = $req->product_material_id;
                $po->is_consignment = $req->has('is_consignment') ? $req->is_consignment : 0;
                $po->po_date = $req->po_date;
                $po->po_number = $req->po_number;
                $po->quantity = $req->quantity;
                $po->total_amount = $req->has('total_price') && $req->total_price == "" ? 0 : str_replace(['.', ','], ['', ''], $req->total_price);
                $po->unit_price = ($po->total_amount / $po->quantity);
                $po->description = $req->has('description') ? $req->description : "";
                $po->save();
                StockJournalHelper::storeFromPo($po);
                if ($req->has('unit_price') && $req->unit_price != 0) {
                    // Query Update Inventory unit_price field
                    Inventory::where('product_material_id', $po->product_material_id)->update(['unit_price' => $po->unit_price]);
                    // Update ProductXProductMaterial total_unit_price
                    $ProductXProductMaterial = ProductXProductMaterial::where('product_material_id', $po->product_material_id);
                    if ($ProductXProductMaterial->count() != 0) {
                        $data = $ProductXProductMaterial->first();
                        $data->total_unit_price = ($data->quantity * $po->unit_price);
                        $data->save();
                    }
                }
                return $po;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $po->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Multiple Data
    public function storeMultiple(Request $req)
    {
        // Berhasil
        try {
            return DB::transaction(function () use ($req) {
                foreach ($req->data as $input) {
                    // Query Insert Data
                    $po = new Po;
                    $po->outlet_id = $input['outlet_id'];
                    $po->supplier_id = $input['supplier_id'];
                    $po->product_material_id = $input['product_material_id'];
                    $po->is_consignment = $input['is_consignment'];
                    $po->po_date = $input['po_date'];
                    $po->po_number = $input['po_number'];
                    $po->quantity = $input['quantity'];;
                    $po->total_amount = $input['total_price'] == "" ? 0 : str_replace(['.', ','], ['', ''], $input['total_price']);
                    $po->unit_price = ($po->total_amount / $po->quantity);
                    $po->save();
                    StockJournalHelper::storeFromPo($po);
                    if ($po->unit_price != 0) {
                        // Query Update Inventory unit_price field
                        Inventory::where('product_material_id', $po->product_material_id)->update(['unit_price' => $po->unit_price]);
                        // Update ProductXProductMaterial total_unit_price
                        $ProductXProductMaterial = ProductXProductMaterial::where('product_material_id', $po->product_material_id);
                        if ($ProductXProductMaterial->count() != 0) {
                            $data = $ProductXProductMaterial->first();
                            $data->total_unit_price = ($data->quantity * $po->unit_price);
                            $data->save();
                        }
                    }
                }
                // Return Success Message
                return response()->json([
                    'title' => 'success',
                    'message' => 'Berhasil Menambah Data!',
                ]);
            });
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);
        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            if ($req->has('unit_price') && $req->unit_price == "") {
                $req->unit_price = 0;
            }
            if (!isset($req->is_consignment)) {
                $req->is_consignment = 0;
            }
            $po = DB::transaction(function () use ($req, $id) {
                // Update Po
                $po = Po::findOrFail($id);
                $po->outlet_id = $req->outlet_id;
                $po->supplier_id = $req->has('supplier_id') ? $req->supplier_id : $po->supplier_id;
                $po->product_material_id = $req->product_material_id;
                $po->is_consignment = $req->is_consignment;
                $po->po_date = $req->po_date;
                $po->po_number = $req->po_number;
                $po->quantity = $req->quantity;
                $po->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
                $po->total_amount = ($req->unit_price * $req->quantity);
                $po->description = $req->has('description') ? $req->description : $po->description;
                $po->save();
                // Update Inventory
                $inventory = Inventory::where('product_material_id', $req->product_material_id)->first();
                $inventory->quantity = ($inventory->quantity - $inventory->quantity + $req->quantity);
                if ($req->has('unit_price') && $req->unit_price != 0) {
                    $inventory->unit_price = $po->unit_price;
                }
                $inventory->save();
                return $po;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $po->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Delete Data
    public function delete($id)
    {
        try {
            DB::transaction(function () use ($id) {
                // Get Po By Id
                $po = Po::whereId($id)->first();
                // Undo Inventory Quantity
                $inventory = Inventory::where('product_material_id', $po->product_material_id)->first();
                $inventory->quantity = ($inventory->quantity - $po->quantity);
                $inventory->save();
                // Delete Po
                $po->delete();
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
