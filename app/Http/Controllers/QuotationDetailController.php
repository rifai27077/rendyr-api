<?php

namespace App\Http\Controllers;

use App\Helpers\ProductHelper;
use App\Models\Product;
use App\Models\QuotationDetail;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class QuotationDetailController extends Controller
{

    // detail page datatable
    public function indexDetail(Request $req, $id)
    {
        try {
            $data = QuotationDetail::where('outlet_id', $req->outlet_id)->where('quotation_id', $id)->with('product');
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('product_name', function ($data) {
                    $variance = "";
                    if ($data->product_variance_id != null || $data->product_variance_id != 0) {
                        $variance =  $data->productVariance->name;
                        return $data->product_name . " - " . $variance;
                    } else {
                        return $data->product_name;
                    }
                })
                ->addColumn('quantity', function ($data) {
                    if ($data->product->uom_id == 0) {
                        return $data->quantity . ' Pcs';
                    } else {
                        return $data->quantity . ' ' . $data->product->uom_name;
                    }
                })
                ->editColumn('unit_amount', function ($data) {
                    if ($data->product_variance_id != null || $data->product_variance_id != 0) {
                        return number_format($data->product_variance_amount + $data->unit_amount, 0, '.', '.');
                    } else {
                        return number_format($data->unit_amount, 0, '.', '.');
                    }
                })
                ->editColumn('discount', function ($data) {
                    if (strlen((string)$data->discount_percentage) <= 2) {
                        return $data->discount_percentage . '%';
                    } else {
                        return number_format($data->discount_percentage, 0, '.', '.');
                    }
                })
                ->editColumn('final_amount', function ($data) {
                    return number_format($data->final_amount, 0, '.', '.');
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get by quotation id
    public function getByQuotationId(Request $req, $quotationId)
    {
        $data = QuotationDetail::where('quotation_id', $quotationId)->with('product')->get()->transform(function($item) {
            $item->stock = ProductHelper::getStock($item->product);
            return $item;
        });
        return response()->json(['data' => $data], 200);
    }

    // get by quotation id (for print)
    public function byQuotationId(Request $req, $id)
    {
        try {
            $data = QuotationDetail::where('outlet_id', $req->outlet_id)->where('quotation_id', $id)->with('product');
            return response()->json($data->get());
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
