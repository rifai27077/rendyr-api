<?php

namespace App\Helpers;

use App\Models\Inventory;
use App\Models\ProductXProductMaterial;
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
            if (isset($value->variant_id)) {
                $detail->product_variance_id = $value->variant_id;
                $detail->product_variance_name = $value->variant_name;
                $detail->product_variance_amount = $value->variant_price;
            }
            // check discount type
            $detail->discount_amount = $value->discount_amount;
            if ($value->discount_is_percent == 1) {
                $detail->discount_percentage = $value->discount_percentage;
            } else {
                $detail->discount_percentage = 0;
            }
            $detail->product_name = $value->product_name;
            $detail->quantity = $value->quantity;
            // unit amount
            $unitAmount = 0;
            $productMaterial = ProductXProductMaterial::where('product_id', $detail->product_id)->get();
            // checked later
            foreach ($productMaterial as $key => $item) {
                $inventory = Inventory::where('product_material_id', $item->product_material_id)->first();
                $unitAmount += $inventory->unit_price ? $inventory->unit_price * $detail->quantity : 0;
            }
            $detail->unit_amount = $unitAmount;
            $detail->amount = str_replace('.', '', $value->product_price);
            $detail->total_amount = $value->subtotal;
            $taxAmount = $detail->total_amount * 0.10;
            $detail->final_amount = ($detail->total_amount + $taxAmount);
            $detail->item_notes = '';
            $detail->save();
        }
    }
}
