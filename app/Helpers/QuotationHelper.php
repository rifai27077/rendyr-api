<?php

namespace App\Helpers;

use App\Models\Quotation;
use App\Models\QuotationDetail;
use Illuminate\Http\Request;

class QuotationHelper
{

    public static function storeQuotationDetails(Request $req, Quotation $quotation)
    {
        foreach (json_decode($req->order_items) as $key => $value) {
            $detail = new QuotationDetail();
            $detail->outlet_id = $req->outlet_id;
            $detail->quotation_id = $quotation->id;
            $detail->product_id = $value->product_id;
            // check is product has variant
            if ($value->variant_id != "") {
                $detail->product_variance_id = $value->variant_id;
                $detail->product_variance_name = $value->variant_name;
                $detail->product_variance_amount = $value->variant_amount;
            }
            // check discount type
            $detail->discount_amount = $value->discount_amount;
            if ($value->discount_is_percent == 1) {
                $detail->discount_percentage = $value->discount;
            } else {
                $detail->discount_percentage = 0;
            }
            $detail->product_name = $value->product_name;
            $detail->quantity = $value->quantity;
            $detail->unit_amount = $value->product_price;
            $detail->amount = $detail->unit_amount * $detail->quantity;
            $detail->total_amount = $value->total_amount;
            $detail->final_amount = $value->final_amount;
            $detail->item_notes = '';
            $detail->save();
        }
    }

}
