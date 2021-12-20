<?php

namespace App\Helpers;

use App\Models\StockJournal;

class StockJournalHelper
{

    public static function storeFromPo($po)
    {
        try {
            $stockJournal = new StockJournal;
            $stockJournal->outlet_id = $po->outlet_id;
            $stockJournal->product_material_id = $po->product_material_id;
            $stockJournal->source_ref = 0;
            $stockJournal->reference_id = $po->id;
            $stockJournal->quantity = $po->quantity;
            $stockJournal->unit_price = $po->unit_price;
            $stockJournal->description = "Pembelian";
            $stockJournal->in_out = 0;
            $stockJournal->save();
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public static function storeFromSo($so)
    {
        try {
            $stockJournal = new StockJournal;
            $stockJournal->outlet_id = $so->outlet_id;
            $stockJournal->product_material_id = $so->product_material_id;
            $stockJournal->source_ref = 1;
            $stockJournal->reference_id = $so->id;
            $stockJournal->quantity = $so->quantity;
            $stockJournal->unit_price = $so->unit_price;
            $stockJournal->description = $so->description;
            $stockJournal->in_out = 1;
            $stockJournal->save();
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    
    public static function storeFromStockOpname($so)
    {
        try {
            $stockJournal = new StockJournal;
            $stockJournal->outlet_id = $so->outlet_id;
            $stockJournal->product_material_id = $so->product_material_id;
            $stockJournal->source_ref = 1;
            $stockJournal->reference_id = $so->id;
            $stockJournal->quantity = intval($so->current_stock) - intval($so->checking_stock) ;
            $stockJournal->unit_price = $so->sale_price;
            $stockJournal->description = "Stock Opname";
            $stockJournal->in_out = 1;
            $stockJournal->save();
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public static function storeFromOrderDetail($orderDetail)
    {
        try {
            foreach ($orderDetail->product->productXProductMaterials as $productXMaterial) {
                $stockJournal = new StockJournal;
                $stockJournal->outlet_id = $orderDetail->outlet_id;
                $stockJournal->product_material_id = $productXMaterial->product_material_id;
                $stockJournal->source_ref = 2;
                $stockJournal->reference_id = $orderDetail->order_id;
                $stockJournal->quantity = $productXMaterial->quantity * $orderDetail->quantity;
                $stockJournal->unit_price = $productXMaterial->productMaterial->inventory->unit_price;
                $stockJournal->in_out = 1;
                $stockJournal->save();
            }
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
