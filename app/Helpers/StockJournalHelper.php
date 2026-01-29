<?php

namespace App\Helpers;

use App\Models\Inventory;
use App\Models\StockJournal;
use Carbon\Carbon;

class StockJournalHelper
{

    public static function storeFromPo($po)
    {
        $stockJournal = new StockJournal;
        $stockJournal->outlet_id = $po->outlet_id;
        $stockJournal->product_material_id = $po->product_material_id;
        $stockJournal->product_material_unit_id = $po->product_material_unit_id ?? null;
        $stockJournal->source_ref = 0;
        $stockJournal->reference_id = $po->id;
        $stockJournal->quantity = $po->quantity;
        $stockJournal->unit_price = $po->unit_price;
        $stockJournal->description = "Pembelian";
        $stockJournal->transaction_date = $po->po_date;
        $stockJournal->in_out = 0;

        $inventory = Inventory::select('id', 'product_material_id', 'quantity')->where('product_material_id', $stockJournal->product_material_id)
            ->where('outlet_id', $stockJournal->outlet_id)
            ->first();

        $stockJournal->current_stock = $inventory->quantity ?? 0;
        $stockJournal->save();
    }

    public static function storeFromExchangeReturn($ex)
    {
        $stockJournal = new StockJournal;
        $stockJournal->outlet_id = $ex["outlet_id"];
        $stockJournal->product_material_id = $ex["product_material_id"];
        $stockJournal->source_ref = 3;
        $stockJournal->reference_id = $ex["product_material_id"];
        $stockJournal->quantity = $ex["quantity"];
        $stockJournal->unit_price = $ex["sale_price"];
        $stockJournal->description = "Klaim Retur Penjualan";
        $stockJournal->transaction_date = $ex["transaction_date"];
        $stockJournal->in_out = 1;
        $inventory = Inventory::select('id', 'product_material_id', 'quantity')->where('product_material_id', $stockJournal->product_material_id)
            ->where('outlet_id', $stockJournal->outlet_id)
            ->first();

        $stockJournal->current_stock = $inventory->quantity ?? 0;
        $stockJournal->save();
    }

    public static function storeFromSo($so)
    {
        $stockJournal = new StockJournal;
        $stockJournal->outlet_id = $so->outlet_id;
        $stockJournal->product_material_id = $so->product_material_id;
        $stockJournal->source_ref = 1;
        $stockJournal->reference_id = $so->id;
        $stockJournal->quantity = $so->quantity;
        $stockJournal->unit_price = $so->unit_price;
        $stockJournal->description = $so->description;
        $stockJournal->transaction_date = $so->so_date;
        $stockJournal->in_out = 1;
        $inventory = Inventory::select('id', 'product_material_id', 'quantity')->where('product_material_id', $stockJournal->product_material_id)
            ->where('outlet_id', $stockJournal->outlet_id)
            ->first();

        $stockJournal->current_stock = $inventory->quantity ?? 0;
        $stockJournal->save();
    }

    public static function storeFromStockOpname($so)
    {
        $inOut = 1;
        if ($so->difference_stock > 0) {
            $inOut = 0;
        }
        $stockJournal = new StockJournal;
        $stockJournal->outlet_id = $so->outlet_id;
        $stockJournal->product_material_id = $so->product_material_id;
        $stockJournal->source_ref = 4;
        $stockJournal->reference_id = $so->id;
        $stockJournal->quantity = $so->difference_stock;
        $stockJournal->unit_price = $so->sale_price;
        $stockJournal->description = "Stock Opname";
        $stockJournal->transaction_date = Carbon::now();
        $stockJournal->in_out = $inOut;

        $inventory = Inventory::select('id', 'product_material_id', 'quantity')->where('product_material_id', $stockJournal->product_material_id)
            ->where('outlet_id', $stockJournal->outlet_id)
            ->first();

        $stockJournal->current_stock = $inventory->quantity ?? 0;
        $stockJournal->save();
    }

    public static function storeFromSellingReturn($return)
    {
        $stockJournal = new StockJournal;
        $stockJournal->outlet_id = $return["outlet_id"];
        $stockJournal->product_material_id = $return["product_material_id"];
        $stockJournal->source_ref = 3;
        $stockJournal->reference_id = $return["product_material_id"];
        $stockJournal->quantity = $return["quantity"];
        $stockJournal->unit_price = $return["sale_price"];
        $stockJournal->description = "Retur Penjualan";
        $stockJournal->transaction_date = Carbon::now();
        $stockJournal->in_out = 0;

        $inventory = Inventory::select('id', 'product_material_id', 'quantity')->where('product_material_id', $stockJournal->product_material_id)
            ->where('outlet_id', $stockJournal->outlet_id)
            ->first();

        $stockJournal->current_stock = $inventory->quantity ?? 0;
        $stockJournal->save();
    }

    // public static function storeFromOrderDetail($orderDetail, $transactionDate)
    // {
    //     foreach ($orderDetail->product->productXProductMaterials as $productXMaterial) {
    //         $stockJournal = new StockJournal;
    //         $stockJournal->outlet_id = $orderDetail->outlet_id;
    //         $stockJournal->product_material_id = $productXMaterial->product_material_id;
    //         $stockJournal->source_ref = 2;
    //         $stockJournal->reference_id = $orderDetail->order_id;
    //         $stockJournal->order_detail_id = $orderDetail->id;
    //         $stockJournal->quantity = $productXMaterial->quantity * $orderDetail->quantity;
    //         $stockJournal->unit_price = $productXMaterial->productMaterial->inventory->unit_price;
    //         $stockJournal->in_out = 1;
    //         $stockJournal->transaction_date = $transactionDate;
    //         $stockJournal->save();
    //     }
    // }

    public static function storeFromOrderDetail($orderDetail, $transactionDate)
    {
        $product = $orderDetail->product;



        // Pastikan produk ada
        if (!$product) return;

        //  Case 1
        if ($product->is_retail == 1 && $product->is_automatic_stock == 1) {
            foreach ($orderDetail->product->productXProductMaterials as $productXMaterial) {
                $stockJournal = new StockJournal;
                $stockJournal->outlet_id = $orderDetail->outlet_id;
                $stockJournal->product_material_id = $productXMaterial->product_material_id;
                $stockJournal->source_ref = 2;
                $stockJournal->reference_id = $orderDetail->order_id;
                $stockJournal->order_detail_id = $orderDetail->id;
                $stockJournal->quantity = $productXMaterial->quantity * $orderDetail->quantity;
                $stockJournal->unit_price = $productXMaterial->productMaterial->inventory->unit_price;
                $stockJournal->in_out = 1;
                $stockJournal->transaction_date = $transactionDate;

                $inventory = Inventory::select('id', 'product_material_id', 'quantity')->where('product_material_id', $stockJournal->product_material_id)
                    ->where('outlet_id', $stockJournal->outlet_id)
                    ->first();

                $stockJournal->current_stock = $inventory->quantity ?? 0;
                $stockJournal->save();
            }
        }

        // CASE 2: Produk resep otomatis → pakai productXProductMaterials
        if ($product->is_retail == 0 && $product->is_automatic_stock == 1) {
            foreach ($product->productXProductMaterials as $productXMaterial) {
                $material = $productXMaterial->productMaterial;
                if (!$material || !$material->inventory) continue;

                $stockJournal = new StockJournal;
                $stockJournal->outlet_id = $orderDetail->outlet_id;
                $stockJournal->product_material_id = $productXMaterial->product_material_id;
                $stockJournal->source_ref = 2;
                $stockJournal->reference_id = $orderDetail->order_id;
                $stockJournal->order_detail_id = $orderDetail->id;
                $stockJournal->quantity = $productXMaterial->quantity * $orderDetail->quantity;
                $stockJournal->unit_price = $material->inventory->unit_price;
                $stockJournal->in_out = 1; // 1 = keluar
                $stockJournal->transaction_date = $transactionDate;
                $inventory = Inventory::select('id', 'product_material_id', 'quantity')->where('product_material_id', $stockJournal->product_material_id)
                    ->where('outlet_id', $stockJournal->outlet_id)
                    ->first();

                $stockJournal->current_stock = $inventory->quantity ?? 0;
                $stockJournal->save();
            }
        }

        // CASE 3: Produk resep manual → pakai mainProductMaterial
        elseif ($product->is_retail == 0 && $product->is_automatic_stock == 0) {
            $mainMaterial = $product->mainProductMaterial;
            if ($mainMaterial && $mainMaterial->productMaterial && $mainMaterial->productMaterial->inventory) {
                $material = $mainMaterial->productMaterial;

                $stockJournal = new StockJournal;
                $stockJournal->outlet_id = $orderDetail->outlet_id;
                $stockJournal->product_material_id = $mainMaterial->product_material_id;
                $stockJournal->source_ref = 2;
                $stockJournal->reference_id = $orderDetail->order_id;
                $stockJournal->order_detail_id = $orderDetail->id;
                $stockJournal->quantity = $mainMaterial->quantity * $orderDetail->quantity;
                $stockJournal->unit_price = $material->inventory->unit_price;
                $stockJournal->in_out = 1; // keluar
                $stockJournal->transaction_date = $transactionDate;
                $inventory = Inventory::select('id', 'product_material_id', 'quantity')->where('product_material_id', $stockJournal->product_material_id)
                    ->where('outlet_id', $stockJournal->outlet_id)
                    ->first();

                $stockJournal->current_stock = $inventory->quantity ?? 0;
                $stockJournal->save();
            }
        }

        // CASE 4: Produk retail → tidak perlu stok jurnal bahan baku
        else { }
    }
}
