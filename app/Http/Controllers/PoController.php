<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Helpers\UomConversionHelper;
use App\Helpers\Util;
use App\Http\Requests\PoMakeStockRequest;
use App\Http\Requests\PoMultipleRequest;
use App\Http\Requests\PoRequest;
use App\Models\Inventory;
use App\Models\Po;
use App\Models\Product;
use App\Models\ProductMaterialUnit;
use App\Models\ProductStockMovement;
use App\Models\ProductXProductMaterial;
use App\Models\StockJournal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PoController extends Controller
{

    // datatable product material stock history
    public function getRecipeDataTable(Request $req)
    {
        $data = StockJournal::with('productMaterial:id,uom_id,name', 'productMaterial.uom:id,name')
            ->select('stock_journals.*')
            ->where('stock_journals.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            });
        // filter product material id
        if ($req->has('product') && $req->product != '') {
            $product = json_decode($req->product);
            $data = $data->whereIn('stock_journals.product_material_id', $product);
        }
        // filter status
        if ($req->has('status') && $req->status != "") {
            if ($req->status == 2)
                $data = $data->where('stock_journals.in_out', 0);
            else if ($req->status == 3)
                $data = $data->where('stock_journals.in_out', 1);
        }
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->whereDate('stock_journals.transaction_date', '>=', $req->startDate)->whereDate('stock_journals.transaction_date', '<=', $req->endDate);
        } else {
            $data = $data->WhereDate('stock_journals.transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
            $data = $data->WhereDate('stock_journals.transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
        }
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('stock_journals.transaction_date', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('type', function ($data) {
                return $data->productMaterial->is_retail == 0 ? 'Bahan Baku' : 'Material Produk';
            })
            ->addColumn('unit_price', function ($data) {
                // return 'Rp ' . number_format($data->unit_price);
                $unit_price = $data->unit_price;

                if (isset($data->orderDetail) && isset($data->orderDetail->product)) {
                    $product = $data->orderDetail->product;

                    // ambil ProductXProductMaterial yang sesuai dengan product_material_id stok journal
                    $pxpm = $product->productXProductMaterials
                        ->where('product_material_id', $data->product_material_id)
                        ->first();

                    if ($pxpm) {
                        // ambil productMaterialUnit yang terkait
                        $pmUnit = $pxpm->productMaterialUnit()->first();

                        if ($pmUnit && isset($pmUnit->unit_price)) {
                            $unit_price = $pmUnit->unit_price;
                        }
                    }
                }

                return 'Rp ' . number_format($unit_price, 0, ",", '.');
            })
            ->addColumn('quantity_with_uom', function ($data) {
                $uomName = $data->productMaterial->uom->name ?? 'Pcs'; // default

                // cek orderDetail & product
                if (isset($data->orderDetail) && isset($data->orderDetail->product)) {
                    $product = $data->orderDetail->product;

                    // ambil ProductXProductMaterial yang sesuai dengan product_material_id stok journal
                    $pxpm = $product->productXProductMaterials
                        ->where('product_material_id', $data->product_material_id)
                        ->first();


                    if ($pxpm) {
                        // ambil productMaterialUnit yang terkait
                        $pmUnit = $pxpm->productMaterialUnit()->first();

                        if ($pmUnit && isset($pmUnit->uom)) {
                            $uomName = $pmUnit->uom->name;
                        }
                    }
                }

                return Util::cleanDecimal($data->quantity) . ' ' . $uomName;
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->addColumn('product_name', function ($data) {
                if ($data->orderDetail != null) {
                    return $data->orderDetail->product_name;
                }
                return "";
            })
            ->editColumn('po_number', function ($data) {
                return $data->po->po_number ?? '';
            })
            ->editColumn('po_total_amount', function ($data) {
                // $po_total_amount = $data->po->total_amount ?? 0;
                $po_total_amount = $data->unit_price * $data->quantity;
                if ($data->in_out == 0) {
                    $po_amount = $data->po->amount ?? 0;
                    $po_total_amount = $po_total_amount - $po_amount;
                }
                return $po_total_amount;
            })
            ->editColumn('po_unit_price', function ($data) {
                return $data->po->unit_price ?? '';
            })
            ->editColumn('po_is_percent', function ($data) {
                return $data->po->is_percent ?? '';
            })
            ->editColumn('po_amount', function ($data) {
                return $data->po->amount ?? '';
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y', strtotime($data->transaction_date ?? $data->created_at));
            })
            ->editColumn('total_amount', function ($data) {
                $total_amount = $data->unit_price * $data->quantity;
                return 'Rp ' . number_format($total_amount);
            })
            ->addColumn('types', function ($data) {
                if ($data->in_out == 1) return "Out";
                else return "In";
            })
            ->make(true);
    }

    // Sum Recipe
    public function getSumRecipe(Request $req)
    {
        if ($req->status == 2) {

            $in = StockJournal::where('stock_journals.outlet_id', $req->outlet_id);

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $in = $in->whereIn('stock_journals.product_material_id', $product);
            }


            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $in = $in->where('transaction_date', '>=', $req->startDate);
                $in = $in->where('transaction_date', '<=', $req->endDate);
            } else {
                $in = $in->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $in = $in->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }


            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $in->whereIn('stock_journals.product_material_id', $product);
            }


            $in = $in->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })
                ->where('in_out', 0)
                ->join('po', 'stock_journals.reference_id', '=', 'po.id')
                ->selectRaw('SUM(po.total_amount) as total_amount_in, SUM(stock_journals.quantity) as quantity_in, stock_journals.product_material_id')
                ->get();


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
                $maxIn = $maxIn->where('transaction_date', '>=', $req->startDate);
                $maxIn = $maxIn->where('transaction_date', '<=', $req->endDate);
            } else {
                $maxIn = $maxIn->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxIn = $maxIn->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxIn->whereIn('stock_journals.product_material_id', $product);
            }

            $maxIn = $maxIn->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MAX(quantity) as max_quantity_in, stock_journals.product_material_id')->where('in_out', 0)->first();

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
                $minIn = $minIn->where('transaction_date', '>=', $req->startDate);
                $minIn = $minIn->where('transaction_date', '<=', $req->endDate);
            } else {
                $minIn = $minIn->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minIn = $minIn->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minIn->whereIn('stock_journals.product_material_id', $product);
            }

            $minIn = $minIn->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MIN(quantity) as min_quantity_in, stock_journals.product_material_id')->where('in_out', 0)->first();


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
                $out = $out->whereIn('stock_journals.product_material_id', $product);
                // dd($product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $out = $out->where('transaction_date', '>=', $req->startDate);
                $out = $out->where('transaction_date', '<=', $req->endDate);
            } else {
                $out = $out->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $out = $out->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $out->whereIn('stock_journals.product_material_id', $product);
            }

            $out = $out->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('SUM(unit_price*quantity) as total_amount_out,SUM(quantity) as quantity_out, stock_journals.product_material_id')->where('in_out', 1)->get();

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

                $maxOut = $maxOut->where('transaction_date', '>=', $req->startDate);
                $maxOut = $maxOut->where('transaction_date', '<=', $req->endDate);
            } else {

                $maxOut = $maxOut->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxOut->whereIn('stock_journals.product_material_id', $product);
            }


            $maxOut = $maxOut->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MAX(quantity) as max_quantity_out, stock_journals.product_material_id')->where('in_out', 1)->first();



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

                $minOut = $minOut->where('transaction_date', '>=', $req->startDate);
                $minOut = $minOut->where('transaction_date', '<=', $req->endDate);
            } else {
                $minOut = $minOut->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minOut->whereIn('stock_journals.product_material_id', $product);
            }


            $minOut = $minOut->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MIN(quantity) as min_quantity_out, stock_journals.product_material_id')->where('in_out', 1)->first();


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

            $in = StockJournal::where('stock_journals.outlet_id', $req->outlet_id);

            $out = StockJournal::where('stock_journals.outlet_id', $req->outlet_id);

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $in = $in->whereIn('stock_journals.product_material_id', $product);
                $out = $out->whereIn('stock_journals.product_material_id', $product);
                // dd($product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $in = $in->where('transaction_date', '>=', $req->startDate);
                $in = $in->where('transaction_date', '<=', $req->endDate);
                $out = $out->where('transaction_date', '>=', $req->startDate);
                $out = $out->where('transaction_date', '<=', $req->endDate);
            } else {
                $in = $in->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $in = $in->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $out = $out->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $out = $out->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $in->whereIn('stock_journals.product_material_id', $product);
                $out->whereIn('stock_journals.product_material_id', $product);
            }

            // $in = $in->whereHas('productMaterial', function (Builder $query) {
            //     $query->where('is_retail', 0);
            // })->selectRaw('SUM(unit_price*quantity) as total_amount_in,SUM(quantity) as quantity_in, product_material_id')->where('in_out', 0)->get();

            $in = $in->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })
                ->where('in_out', 0)
                ->join('po', 'stock_journals.reference_id', '=', 'po.id')
                ->selectRaw('
        SUM(po.total_amount) as total_amount_in,
        SUM(stock_journals.quantity) as quantity_in,
        stock_journals.product_material_id
    ')
                ->get();


            $out = $out->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('SUM(unit_price*quantity) as total_amount_out,SUM(quantity) as quantity_out, stock_journals.product_material_id')->where('in_out', 1)->get();



            // max in out
            $maxIn = StockJournal::where('stock_journals.outlet_id', $req->outlet_id);

            $maxOut = StockJournal::where('stock_journals.outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $maxIn = $maxIn->where('transaction_date', '>=', $req->startDate);
                $maxIn = $maxIn->where('transaction_date', '<=', $req->endDate);
                $maxOut = $maxOut->where('transaction_date', '>=', $req->startDate);
                $maxOut = $maxOut->where('transaction_date', '<=', $req->endDate);
            } else {
                $maxIn = $maxIn->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxIn = $maxIn->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxIn->whereIn('stock_journals.product_material_id', $product);
                $maxOut->whereIn('stock_journals.product_material_id', $product);
            }


            $maxIn = $maxIn->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MAX(quantity) as max_quantity_in, stock_journals.product_material_id')->where('in_out', 0)->first();

            $maxOut = $maxOut->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MAX(quantity) as max_quantity_out, stock_journals.product_material_id')->where('in_out', 1)->first();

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

            $minIn = StockJournal::where('stock_journals.outlet_id', $req->outlet_id);

            $minOut = StockJournal::where('stock_journals.outlet_id', $req->outlet_id);


            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $minIn = $minIn->where('transaction_date', '>=', $req->startDate);
                $minIn = $minIn->where('transaction_date', '<=', $req->endDate);
                $minOut = $minOut->where('transaction_date', '>=', $req->startDate);
                $minOut = $minOut->where('transaction_date', '<=', $req->endDate);
            } else {
                $minIn = $minIn->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minIn = $minIn->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->where('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->where('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minIn->whereIn('stock_journals.product_material_id', $product);
                $minOut->whereIn('stock_journals.product_material_id', $product);
            }

            $minIn = $minIn->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MIN(quantity) as min_quantity_in, stock_journals.product_material_id')->where('in_out', 0)->first();

            $minOut = $minOut->whereHas('productMaterial', function (Builder $query) {
                $query->where('is_retail', 0);
            })->selectRaw('MIN(quantity) as min_quantity_out, stock_journals.product_material_id')->where('in_out', 1)->first();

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
            $data = StockJournal::where('outlet_id', $req->outlet_id)
                ->with(
                    'productMaterial.uom',
                    'productMaterial.productXProductMaterial',
                    'productMaterial.productXProductMaterial.product'
                )
                ->where(function ($q) {
                    $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                        $query->where('is_retail', 1);
                    })
                        ->orWhereHas('productMaterial', function (Builder $query) {
                            $query->where('is_automatic_stock', 0);
                        });
                });
            // ->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
            //     $query->where('is_retail', 1);
            // });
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

            // $name = "Stock In";

            //         // Pastikan saleOrder aman
            //         $saleOrder = $data->saleOrder ?? null;
            //         $customerId = $saleOrder->customer_id ?? null;

            //         if ($data->source_ref == 1) {
            //             if ($customerId === null) {
            //                 $name = "Stock Waste";
            //             } else {
            //                 $name = "Stock Out Non Cashier";
            //             }
            //         } elseif ($data->source_ref == 2) {
            //             $name = "Kasir";
            //         } elseif ($data->source_ref == 3) {
            //             $name = "Klaim Return Barang Senilai";
            //         }

            if ($req->has('stock_source') && $req->stock_source != '') {
                if ($req->stock_source == 1) {
                    // Kasir
                    $data->where('source_ref', 2);
                } else if ($req->stock_source == 2) {
                    // Stock Waste (Stock Out Non Cashier Without Customer)
                    $data->where('source_ref', 1)->whereHas('saleOrder', function (Builder $query) {
                        $query->whereNull('customer_id');
                    });
                } else if ($req->stock_source == 3) {
                    // Stock Waste (Stock Out Non Cashier With Customer)
                    $data->where('source_ref', 1)->whereHas('saleOrder', function (Builder $query) {
                        $query->whereNotNull('customer_id');
                    });
                } else if ($req->stock_source == 4) {
                    // Klaim Return Barang Senilai In
                    $data->where('source_ref', 3)->where('in_out', 0);
                } else if ($req->stock_source == 5) {
                    // Klaim Return Barang Senilai Out
                    $data->where('source_ref', 3)->where('in_out', 1);
                }
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereDate('transaction_date', '>=', $req->startDate);
                $data->whereDate('transaction_date', '<=', $req->endDate);
            } else {
                $data->whereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d'));
                $data->whereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d'));
            }
            return DataTables::eloquent($data->orderBy('id', 'DESC'))
                ->addIndexColumn()
                ->addColumn('type', function ($data) {
                    return optional(optional(optional($data->productMaterial)->productXProductMaterial)->product)->is_retail == 0
                        ? 'Bahan Baku'
                        : 'Material Produk';
                })
                ->addColumn('material_name', function ($data) {
                    return $data->productMaterial->name ?? '';
                })
                ->addColumn('unit_price', function ($data) {
                    return 'Rp ' . number_format($data->unit_price, 2, ',', '.');
                })
                ->addColumn('dates', function ($data) {
                    return date('d-m-Y', strtotime($data->transaction_date ?? $data->created_at));
                })
                ->editColumn('quantity', function ($data) {
                    return Util::cleanDecimal($data->quantity) . ' ' . $data->productMaterial->uom->name ?? 'Pcs';
                })
                ->editColumn('po_number', function ($data) {
                    return $data->po->po_number ?? '';
                })
                ->editColumn('po_total_amount', function ($data) {
                    // return $data->po->total_amount ?? '';
                    $po_total_amount = $data->unit_price * $data->quantity;
                    if ($data->in_out == 0) {
                        $po_amount = $data->po->amount ?? 0;
                        $po_total_amount = $po_total_amount - $po_amount;
                    }
                    return $po_total_amount;
                })
                ->addColumn('source_ref_name', function ($data) {
                    // Default
                    $name = "Pembelian Stok";

                    // Pastikan saleOrder aman
                    $saleOrder = $data->saleOrder ?? null;
                    $customerId = $saleOrder->customer_id ?? null;

                    if ($data->source_ref == 1) {
                        if ($customerId === null) {
                            $name = "Pengeluaran Stok tanpa Customer (Stock Waste)";
                        } else {
                            $name = "Pengeluaran Stok dengan Customer (Penjualan Non Kasir)";
                        }
                    } elseif ($data->source_ref == 2) {
                        $name = "Penjualan Kasir";
                    } elseif ($data->source_ref == 3 && $data->in_out == 0) {
                        $name = "Retur Masuk (Pengembalian Barang dari Customer)";
                    } elseif ($data->source_ref == 3 && $data->in_out == 1) {
                        $name = "Retur Keluar (Tukar Barang)";
                    }

                    return $name;
                })

                ->editColumn('reference_id', function ($data) {
                    return $data->reference_id ?? '';
                })
                ->editColumn('order_detail_id', function ($data) {
                    return $data->order_detail_id ?? '';
                })
                ->editColumn('po_unit_price', function ($data) {
                    return $data->po->unit_price ?? '';
                })
                ->editColumn('po_is_percent', function ($data) {
                    return $data->po->is_percent ?? '';
                })
                ->editColumn('po_amount', function ($data) {
                    return $data->po->amount ?? '';
                })
                ->editColumn('description', function ($data) {
                    return $data->description ?? '';
                })
                ->addColumn('total_amount', function ($data) {
                    $total_amount = $data->unit_price * $data->quantity;
                    return 'Rp ' . number_format($total_amount, 2, ',', '.');
                })
                ->addColumn('types', function ($data) {
                    if ($data->in_out == 1) {
                        return "Out";
                    } else {
                        return "In";
                    }
                })
                ->filter(function ($query) use ($req) {
                    if ($req->has('search') && $req->search != '')
                        $query->where(function ($q) use ($req) {
                            $q->whereHas('productMaterial', function (Builder $innerQuery) use ($req) {
                                $innerQuery->where('name', 'like', "%$req->search%");
                            })->orWhere('description', 'like', "%$req->search%");
                        });
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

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
                $in = $in->WhereDate('transaction_date', '>=', $req->startDate);
                $in = $in->WhereDate('transaction_date', '<=', $req->endDate);
            } else {
                $in = $in->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $in = $in->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            // if ($req->has('product') && $req->product != '') {
            //     // dd($req->product);
            //     $product = json_decode($req->product);
            //     $in->whereIn('product_material_id', $product);
            // }


            $in = $in->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })->orWhereHas('productMaterial', function (Builder $query) {
                    $query->where('is_automatic_stock', 0);
                });
            })->selectRaw('SUM(unit_price*quantity) as total_amount_in,SUM(quantity) as quantity_in, product_material_id')->where('in_out', 0)->get();

            $out = (object) [
                [
                    "total_amount_out" => "0",
                    "quantity_out" => "0",
                    "product_material_id" => ""
                ]
            ];

            $discarded = (object) [
                [
                    "total_stock_discarded" => "0",
                    "quantity_discarded" => "0",
                    "product_material_id" => ""
                ]
            ];



            //maxIn
            $maxIn = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $maxIn = $maxIn->WhereDate('transaction_date', '>=', $req->startDate);
                $maxIn = $maxIn->WhereDate('transaction_date', '<=', $req->endDate);
            } else {
                $maxIn = $maxIn->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxIn = $maxIn->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxIn->whereIn('product_material_id', $product);
            }

            $maxIn = $maxIn->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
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
                $minIn = $minIn->WhereDate('transaction_date', '>=', $req->startDate);
                $minIn = $minIn->WhereDate('transaction_date', '<=', $req->endDate);
            } else {
                $minIn = $minIn->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minIn = $minIn->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minIn->whereIn('product_material_id', $product);
            }

            $minIn = $minIn->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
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
            $discarded = StockJournal::where('outlet_id', $req->outlet_id)->whereHas('saleOrder', function (Builder $query) {
                $query->where('customer_id', null);
            });

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $out = $out->whereIn('product_material_id', $product);
                $discarded = $discarded->whereIn('product_material_id', $product);
                // dd($product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $out = $out->WhereDate('transaction_date', '>=', $req->startDate);
                $out = $out->WhereDate('transaction_date', '<=', $req->endDate);
                $discarded = $discarded->WhereDate('transaction_date', '>=', $req->startDate);
                $discarded = $discarded->WhereDate('transaction_date', '<=', $req->endDate);
            } else {
                $out = $out->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $discarded = $discarded->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $discarded = $discarded->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $out->whereIn('product_material_id', $product);
                $discarded->whereIn('product_material_id', $product);
            }

            $out = $out->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('SUM(unit_price*quantity) as total_amount_out,SUM(quantity) as quantity_out, product_material_id')->where('in_out', 1)->get();

            $discarded = $discarded->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('SUM(unit_price*quantity) as total_stock_discarded,SUM(quantity) as quantity_discarded, product_material_id')->where('in_out', 1)->get();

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

                $maxOut = $maxOut->WhereDate('transaction_date', '>=', $req->startDate);
                $maxOut = $maxOut->WhereDate('transaction_date', '<=', $req->endDate);
            } else {

                $maxOut = $maxOut->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxOut->whereIn('product_material_id', $product);
            }


            $maxOut = $maxOut->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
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

                $minOut = $minOut->WhereDate('transaction_date', '>=', $req->startDate);
                $minOut = $minOut->WhereDate('transaction_date', '<=', $req->endDate);
            } else {
                $minOut = $minOut->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minOut->whereIn('product_material_id', $product);
            }


            $minOut = $minOut->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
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

            $discarded = StockJournal::where('outlet_id', $req->outlet_id)->whereHas('saleOrder', function (Builder $query) {
                $query->where('customer_id', null);
            });

            if ($req->has('product') && $req->product != '') {
                $product = json_decode($req->product);
                $in = $in->whereIn('product_material_id', $product);
                $out = $out->whereIn('product_material_id', $product);
                $discarded = $discarded->whereIn('product_material_id', $product);
                // dd($product);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $in = $in->WhereDate('transaction_date', '>=', $req->startDate);
                $in = $in->WhereDate('transaction_date', '<=', $req->endDate);
                $out = $out->WhereDate('transaction_date', '>=', $req->startDate);
                $out = $out->WhereDate('transaction_date', '<=', $req->endDate);
                $discarded = $discarded->WhereDate('transaction_date', '>=', $req->startDate);
                $discarded = $discarded->WhereDate('transaction_date', '<=', $req->endDate);
            } else {
                $in = $in->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $in = $in->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $out = $out->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $discarded = $discarded->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $discarded = $discarded->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $in->whereIn('product_material_id', $product);
                $out->whereIn('product_material_id', $product);
                $discarded->whereIn('product_material_id', $product);
            }

            $in = $in->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('SUM(unit_price*quantity) as total_amount_in,SUM(quantity) as quantity_in, product_material_id')->where('in_out', 0)->get();

            $out = $out->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('SUM(unit_price*quantity) as total_amount_out,SUM(quantity) as quantity_out, product_material_id')->where('in_out', 1)->get();

            $discarded = $discarded->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('SUM(unit_price*quantity) as total_stock_discarded,SUM(quantity) as quantity_discarded, product_material_id')->where('in_out', 1)->get();

            // max in out
            $maxIn = StockJournal::where('outlet_id', $req->outlet_id);

            $maxOut = StockJournal::where('outlet_id', $req->outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $maxIn = $maxIn->WhereDate('transaction_date', '>=', $req->startDate);
                $maxIn = $maxIn->WhereDate('transaction_date', '<=', $req->endDate);
                $maxOut = $maxOut->WhereDate('transaction_date', '>=', $req->startDate);
                $maxOut = $maxOut->WhereDate('transaction_date', '<=', $req->endDate);
            } else {
                $maxIn = $maxIn->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxIn = $maxIn->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $maxOut = $maxOut->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $maxIn->whereIn('product_material_id', $product);
                $maxOut->whereIn('product_material_id', $product);
            }


            $maxIn = $maxIn->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('MAX(quantity) as max_quantity_in, product_material_id')->where('in_out', 0)->first();

            $maxOut = $maxOut->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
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
                $minIn = $minIn->WhereDate('transaction_date', '>=', $req->startDate);
                $minIn = $minIn->WhereDate('transaction_date', '<=', $req->endDate);
                $minOut = $minOut->WhereDate('transaction_date', '>=', $req->startDate);
                $minOut = $minOut->WhereDate('transaction_date', '<=', $req->endDate);
            } else {
                $minIn = $minIn->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minIn = $minIn->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('transaction_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d H:i:s'));
                $minOut = $minOut->WhereDate('transaction_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d H:i:s'));
            }

            // check by product
            if ($req->has('product') && $req->product != '') {
                // dd($req->product);
                $product = json_decode($req->product);
                $minIn->whereIn('product_material_id', $product);
                $minOut->whereIn('product_material_id', $product);
            }

            $minIn = $minIn->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
            })->selectRaw('MIN(quantity) as min_quantity_in, product_material_id')->where('in_out', 0)->first();

            $minOut = $minOut->where(function ($q) {
                $q->whereHas('productMaterial.productThroughProductXProductMaterial', function (Builder $query) {
                    $query->where('is_retail', 1);
                })
                    ->orWhereHas('productMaterial', function (Builder $query) {
                        $query->where('is_automatic_stock', 0);
                    });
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

        // $discarded = (object) [
        //     [
        //         "total_stock_discarded" => "0",
        //         "quantity_discarded" => "0",
        //         "product_material_id" => ""
        //     ]
        // ];

        // if ($discarded[0]['total_stock_discarded'] == null) {
        //     $discarded[0]['total_stock_discarded'] = "0";
        // }

        // if ($discarded[0]['quantity_discarded'] == null) {
        //     $discarded[0]['quantity_discarded'] = "0";
        // }

        $data = [];
        array_push($data, $in, $out, $maxIn, $minIn, $maxOut, $minOut, $discarded);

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
                ->editColumn('quantity', function ($data) {
                    return Util::cleanDecimal($data->quantity);
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getByReferenceId(Request $req, $referenceId)
    {
        $data = Po::with('productMaterial:id,name', 'supplier:id,name')
            ->select('po.*')
            ->where([
                ['po.id', $referenceId],
                ['po.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
            ]);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '')
            $data = $data->whereDate('po.created_at', '>=', $req->startDate)
                ->whereDate('po.created_at', '<=', $req->endDate);
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('po.created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('unit_price', function ($data) {
                return 'Rp ' . number_format($data->unit_price, 0, null, '.');
            })
            ->editColumn('po_date', function ($data) {
                return Carbon::parse($data->po_date)->format('d-m-Y');
            })
            ->make(true);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = Po::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['id', $id]
        ])->with('productMaterial', 'productMaterial.uom', 'supplier', 'productMaterial.productThroughProductXProductMaterial:image')->first();
        return response()->json($data);
    }

    // store
    public function store(PoRequest $req)
    {
        return DB::transaction(function () use ($req) {

            $quantityInBase = $req->quantity;
            $unitPriceInBase = str_replace(['.', ','], ['', ''], $req->unit_price);

            // Jika pembelian menggunakan satuan konversi
            if ($req->has('product_material_unit_id') && $req->filled('product_material_unit_id')) {
                $productMaterialUnit = ProductMaterialUnit::find($req->product_material_unit_id);

                if ($productMaterialUnit) {
                    // Jika satuan konversi lebih kecil dari satuan dasar
                    if ($productMaterialUnit->is_smaller == 1) {
                        // contoh: 1 pack = 1000 gr, beli 5 gr → 5 / 1000 = 0.005 pack
                        $quantityInBase = $req->quantity / $productMaterialUnit->conversion_value;
                        $unitPriceInBase = $unitPriceInBase * $productMaterialUnit->conversion_value;
                    } else {
                        // contoh: 1 karton = 12 pack, beli 2 karton → 2 * 12 = 24 pack
                        $quantityInBase = $req->quantity * $productMaterialUnit->conversion_value;
                        $unitPriceInBase = $unitPriceInBase / $productMaterialUnit->conversion_value;
                    }
                }
            }

            // $totalAmountInBase = $quantityInBase * $unitPriceInBase;
            \Log::info('quantityInBase: ' . $quantityInBase);
            \Log::info('unitPriceInBase: ' . $unitPriceInBase);
            $totalAmountInBase = (float) $quantityInBase * (float) $unitPriceInBase;

            // store po
            $po = new Po;
            $po->outlet_id = $req->outlet_id;
            $po->product_material_id = $req->product_material_id;
            $po->payment_method_id = $req->payment_method_id;
            $po->supplier_id = $req->has('supplier_id') ? $req->supplier_id : null;
            $po->is_consignment = $req->has('is_consignment') ? $req->is_consignment : 0;
            $po->po_number = $req->has('po_number') ? $req->po_number : '';
            $po->po_date = $req->po_date;
            // $po->quantity = $req->quantity;
            $po->quantity = $quantityInBase;
            // $po->total_amount = str_replace(['.', ','], ['', ''], $req->total_price);
            // $po->unit_price = ($po->total_amount / $po->quantity);
            // $po->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
            // $po->total_amount = $totalAmountInBase;
            // $po->unit_price = $unitPriceInBase;
            $po->description = $req->has('description') ? $req->description : "";

            $amountRaw = $req->has('amount') ? $req->amount : 0;
            $isPercent = $req->has('is_percent') ? $req->is_percent : 0;

            if ($isPercent == 1) {
                $couponAmount = $amountRaw / 100;
            } else {
                $couponAmount = str_replace(['.', ','], ['', ''], $amountRaw);
            }

            // Hitung diskon
            $amountRaw = $req->has('amount') ? $req->amount : 0;
            $isPercent = $req->has('is_percent') ? $req->is_percent : 0;

            // Convert formatted number
            $amountRawClean = str_replace(['.', ','], ['', ''], $amountRaw);

            // Hitung nilai diskon
            if ($isPercent == 1) {
                // contoh: 10% berarti 0.10
                $discountValue = $totalAmountInBase * ($amountRawClean / 100);
            } else {
                $discountValue = $amountRawClean;
            }

            // Total setelah diskon
            $totalAmountInBaseAfterDiscount = $totalAmountInBase - $discountValue;
            if ($totalAmountInBaseAfterDiscount < 0) {
                $totalAmountInBaseAfterDiscount = 0; // safety
            }

            // Hitung unit price setelah diskon
            $unitPriceInBaseAfterDiscount = $quantityInBase > 0
                ? $totalAmountInBaseAfterDiscount / $quantityInBase
                : 0;

            $po->total_amount = $totalAmountInBaseAfterDiscount;
            $po->unit_price = $unitPriceInBase;
            $po->is_percent = $isPercent;
            $po->amount = $couponAmount;

            $po->save();
            // store stock journal
            StockJournalHelper::storeFromPo($po);
            // update unit price
            Inventory::where('product_material_id', $po->product_material_id)->update(['unit_price' => $po->unit_price]);
            // update total_unit_price
            $ProductXProductMaterial = ProductXProductMaterial::where('product_material_id', $po->product_material_id)->first();
            if ($ProductXProductMaterial) {
                $ProductXProductMaterial->total_unit_price = $po->unit_price * $ProductXProductMaterial->quantity;
                $ProductXProductMaterial->save();
            }

            UomConversionHelper::updateConvertedStock($po->product_material_id);

            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $po->id
            ]);
        });
    }

    // store multiple data
    public function storeMultiple(PoMultipleRequest $req)
    {
        return DB::transaction(function () use ($req) {
            foreach (json_decode($req->items) as $item) {
                $po = new Po;
                $po->outlet_id = $req->outlet_id;
                $po->product_material_id = $item->id;
                $po->supplier_id = $req->has('supplier_id') ? $req->supplier_id : null;
                $po->payment_method_id = $req->payment_method_id;
                $po->is_consignment = $req->has('is_consignment') ? $req->is_consignment : 0;
                $po->po_number = $req->has('po_number') ? $req->po_number : '';
                $po->po_date = $req->po_date;
                $po->quantity = $item->quantity;
                $po->total_amount = str_replace(['.', ','], ['', ''], $item->total_price);
                // $po->unit_price = ($po->total_amount / $po->quantity);
                $po->unit_price = str_replace(['.', ','], ['', ''], $item->unit_price);
                $po->description = $req->has('description') ? $req->description : "";

                $amountRaw = isset($item->amount) ? $item->amount : 0;
                $isPercent = isset($item->is_percent) ? $item->is_percent : 0;

                if ($isPercent == 1) {
                    $couponAmount = $amountRaw / 100;
                } else {
                    $couponAmount = str_replace(['.', ','], ['', ''], $amountRaw);
                }

                $po->is_percent = $isPercent;
                $po->amount = $couponAmount;


                $po->save();
                // store stock journal
                StockJournalHelper::storeFromPo($po);
                // update unit price
                Inventory::where('product_material_id', $po->product_material_id)->update(['unit_price' => $po->unit_price]);
                // update total_unit_price
                $ProductXProductMaterial = ProductXProductMaterial::where('product_material_id', $po->product_material_id)->first();
                if ($ProductXProductMaterial) {
                    $ProductXProductMaterial->total_unit_price = $po->unit_price * $ProductXProductMaterial->quantity;
                    $ProductXProductMaterial->save();
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
            ]);
        });
    }

    public static function countAvailableStock(Product $data = null, $productId = null)
    {
        if (!$data && !$productId) return 0;

        if (!$data) {
            $data = Product::with([
                'productXProductMaterials.productMaterial.inventory',
                'productXProductMaterials.productMaterialUnit',
            ])->find($productId);
        }

        if (!$data) return 0;
        if ($data->maintain_stock != 1) return 0;

        $availableStocks = [];

        foreach ($data->productXProductMaterials ?? [] as $pxpm) {
            $requiredQty = $pxpm->quantity ?: 0;
            if ($requiredQty <= 0) continue;

            // Ambil stok bahan baku dari inventory (satuan dasar)
            $inventoryQty = optional($pxpm->productMaterial->inventory)->quantity ?? 0;
            if ($inventoryQty <= 0) continue;

            // Ambil konversi satuan jika pakai unit lain
            $conversionValue = 1;
            if ($pxpm->product_material_unit_id) {
                $pmu = ProductMaterialUnit::select('conversion_value', 'is_smaller')->find($pxpm->product_material_unit_id);
                if ($pmu) {
                    $conversionValue = $pmu->is_smaller ? $pmu->conversion_value : (1 / $pmu->conversion_value);
                }
            }


            // Konversi stok bahan baku ke satuan resep
            $availableQty = $inventoryQty * $conversionValue;

            // Hitung bahan yang sudah dialokasikan ke produk lain (produk yang stoknya sudah dibuat)
            $allocatedQty = DB::table('product_x_product_material as pxpm2')
                ->join('product_stock_movements as psm', 'psm.product_id', '=', 'pxpm2.product_id')
                ->where('pxpm2.product_material_id', $pxpm->product_material_id)
                ->whereNull('pxpm2.deleted_at')
                ->where('psm.type', 'make_stock')
                ->where('pxpm2.product_id', '!=', $data->id)
                ->selectRaw('SUM(pxpm2.quantity * psm.quantity) as total_allocated')
                ->value('total_allocated') ?? 0;

            $effectiveQty = max($availableQty - $allocatedQty, 0);

            if ($effectiveQty <= 0) continue;

            // Berapa banyak produk jadi bisa dibuat dari stok bahan baku yang tersisa
            $canProduce = floor($effectiveQty / $requiredQty);
            $availableStocks[] = $canProduce;
        }

        return count($availableStocks) > 0 ? min($availableStocks) : 0;
    }

    // make stock
    public function makeStock(PoMakeStockRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $product_x_product_material = ProductXProductMaterial::where('outlet_id', $req->outlet_id)
                ->where('product_material_id', $req->product_material_id)
                ->orderBy('id', 'ASC')
                ->withTrashed()
                ->first();

            if (!$product_x_product_material) {
                return response()->json(['title' => 'error', 'message' => 'Bahan baku tidak ditemukan']);
            }

            // 1. Update Eager Loading
            // Kita perlu: 
            // - Inventory & Uom Inventory (untuk fallback)
            // - ProductMaterialUnit & Uom-nya (untuk target satuan resep)
            $product = Product::with([
                'productXProductMaterials.productMaterial.inventory.uom',
                'productXProductMaterials.productMaterialUnit.uom' // <--- Tambahkan ini untuk ambil nama satuan resep
            ])->find($product_x_product_material->product_id);

            if (!$product) {
                return response()->json(['title' => 'error', 'message' => 'Produk tidak ditemukan'], 404);
            }

            // =================================================================
            // TAHAP 1: VALIDASI STOK (Display dalam Satuan Resep)
            // =================================================================
            $insufficientStocks = [];

            foreach ($product->productXProductMaterials as $pxpm) {
                // 1. Tentukan Jumlah & Satuan Target (Sesuai Resep)
                $requiredQtyRecipeUnit = $pxpm->quantity * $req->quantity; // Ini murni qty resep
                $pmu = $pxpm->productMaterialUnit; // Unit konversi (jika ada)

                // Default: Satuan Resep sama dengan Satuan Inventory
                $targetUnitName = $pxpm->productMaterial->inventory->uom->name ?? 'Unit';

                // Jika ada Product Material Unit (artinya resep pakai satuan beda), ambil namanya
                if ($pmu && $pmu->uom) {
                    $targetUnitName = $pmu->uom->name;
                }

                // 2. Hitung kebutuhan dalam satuan Inventory (Untuk Pengecekan Logika)
                $requiredQtyInInventoryUnit = $requiredQtyRecipeUnit;

                if ($pmu) {
                    if ($pmu->is_smaller) {
                        // Resep lebih kecil (misal: Gram), Inventory (Kg) -> Dibagi
                        $requiredQtyInInventoryUnit = $requiredQtyRecipeUnit / $pmu->conversion_value;
                    } else {
                        // Resep lebih besar (misal: Box), Inventory (Pcs) -> Dikalikan
                        $requiredQtyInInventoryUnit = $requiredQtyRecipeUnit * $pmu->conversion_value;
                    }
                }

                // 3. Ambil Stok Inventory Saat Ini (Satuan Inventory)
                $inventory = $pxpm->productMaterial->inventory;
                $currentStockInInventoryUnit = $inventory ? $inventory->quantity : 0;

                // 4. Cek Apakah Kurang? (Bandingkan Apple-to-Apple dalam satuan Inventory)
                // Gunakan round untuk menghindari masalah presisi floating point
                if (round($currentStockInInventoryUnit, 6) < round($requiredQtyInInventoryUnit, 6)) {

                    // 5. Konversi Stok Inventory -> Satuan Resep (Untuk Display ke User)
                    $currentStockInRecipeUnit = $currentStockInInventoryUnit;

                    if ($pmu) {
                        if ($pmu->is_smaller) {
                            // Kebalikan logika di atas:
                            // Jika tadi dibagi, sekarang dikali agar jadi satuan kecil
                            // Contoh: Punya 0.5 Kg. Resep butuh Gram. 0.5 * 1000 = 500 Gram.
                            $currentStockInRecipeUnit = $currentStockInInventoryUnit * $pmu->conversion_value;
                        } else {
                            // Kebalikan logika di atas:
                            // Jika tadi dikali, sekarang dibagi.
                            // Contoh: Punya 5 Pcs. Resep butuh Box (isi 10). 5 / 10 = 0.5 Box.
                            $currentStockInRecipeUnit = $currentStockInInventoryUnit / $pmu->conversion_value;
                        }
                    }

                    $insufficientStocks[] = [
                        'material_name'  => $pxpm->productMaterial->name,
                        'unit'           => $targetUnitName, // <--- Nama satuan sesuai resep
                        'current_stock'  => (float) $currentStockInRecipeUnit, // Stok gudang yg sudah dikonversi ke satuan resep
                        'required_stock' => (float) $requiredQtyRecipeUnit,    // Kebutuhan murni resep
                        'shortage'       => (float) ($requiredQtyRecipeUnit - $currentStockInRecipeUnit)
                    ];
                }
            }

            if (count($insufficientStocks) > 0) {
                return response()->json([
                    'title' => 'error',
                    'message' => 'Stok beberapa bahan baku tidak mencukupi.',
                    'data' => $insufficientStocks
                ], 400);
            }

            // =================================================================
            // TAHAP 2: EKSEKUSI (Jika Aman)
            // =================================================================
            // ... (Kode penyimpanan PO dan pemotongan stok inventory TETAP SAMA seperti sebelumnya) ...
            // Pastikan logika pemotongan stok inventory menggunakan $requiredQtyInInventoryUnit 
            // yang dihitung ulang agar konsisten.

            // Simpan PO
            $po = new Po;
            $po->outlet_id = $req->outlet_id;
            $po->product_material_id = $req->product_material_id;
            $po->payment_method_id = $req->payment_method_id;
            $po->supplier_id = $req->has('supplier_id') ? $req->supplier_id : null;
            $po->is_consignment = $req->has('is_consignment') ? $req->is_consignment : 0;
            $po->po_number = $req->has('po_number') ? $req->po_number : '';
            $po->po_date = $req->po_date;
            $po->quantity = $req->quantity;
            $po->total_amount = str_replace(['.', ','], ['', ''], $req->total_price);
            $po->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
            $po->description = $req->description ?? '';
            $po->save();

            // Potong Stok
            foreach ($product->productXProductMaterials as $pxpm) {
                // Hitung ulang kebutuhan inventory (logic sama persis dgn validasi)
                $requiredQty = $pxpm->quantity * $req->quantity;
                $pmu = $pxpm->productMaterialUnit;
                $requiredQtyInInventoryUnit = $requiredQty;

                if ($pmu) {
                    if ($pmu->is_smaller) {
                        $requiredQtyInInventoryUnit = $requiredQty / $pmu->conversion_value;
                    } else {
                        $requiredQtyInInventoryUnit = $requiredQty * $pmu->conversion_value;
                    }
                }

                $inventory = $pxpm->productMaterial->inventory;
                if ($inventory) {
                    $inventory->quantity -= $requiredQtyInInventoryUnit;
                    $inventory->save();
                }

                ProductStockMovement::create([
                    'outlet_id' => $req->outlet_id,
                    'product_id' => $pxpm->product_material_id,
                    'quantity' => -$requiredQtyInInventoryUnit,
                    'type' => 'consume_material',
                    'reference_id' => $po->id,
                    'reference_table' => 'po',
                    'description' => 'Konsumsi bahan baku untuk produksi produk ' . $product->name,
                ]);

                UomConversionHelper::updateConvertedStock($pxpm->product_material_id);
            }

            // ... (Sisa kode penyimpanan product movement produk jadi & journal tetap sama) ...

            ProductStockMovement::create([
                'outlet_id' => $req->outlet_id,
                'product_id' => $product->id,
                'quantity' => $req->quantity,
                'type' => 'make_stock',
                'reference_id' => $po->id,
                'reference_table' => 'po',
                'description' => 'Produksi stok produk jadi dari PO #' . $po->po_number,
            ]);

            StockJournalHelper::storeFromPo($po);

            $ProductXProductMaterial = ProductXProductMaterial::where('product_material_id', $po->product_material_id)->first();
            if ($ProductXProductMaterial) {
                $ProductXProductMaterial->total_unit_price = $po->unit_price * $ProductXProductMaterial->quantity;
                $ProductXProductMaterial->save();
            }

            UomConversionHelper::updateConvertedStock($po->product_material_id);

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil memproduksi stok produk!',
                'id' => $po->id
            ]);
        });
    }

    // Delete Data
    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $po = Po::find($id);
            if (!$po)
                return response()->make('', 204);
            $inventory = Inventory::where('product_material_id', $po->product_material_id)->first();
            if ($inventory) {
                $inventory->quantity = ($inventory->quantity - $po->quantity);
                $inventory->save();
            }
            $po->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        });
    }
}
