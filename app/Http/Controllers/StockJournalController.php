<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Helpers\UomConversionHelper;
use App\Http\Requests\StockJournalRequest;
use App\Http\Requests\StockJournalUpdatePriceRequest;
use App\Models\Inventory;
use App\Models\Po;
use App\Models\ProductXProductMaterial;
use App\Models\SaleOrder;
use App\Models\StockJournal;
use Illuminate\Support\Facades\DB;

class StockJournalController extends Controller
{

    // update
    public function update(StockJournalRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            $data = StockJournal::find($id);
            if (!$data)
                return response()->make('', 204);
            $totalPrice = str_replace(['.', ','], ['', ''], $req->total_price);
            // $data->quantity = $req->quantity;
            $data->quantity = str_replace(',', '.', str_replace('.', '', $req->quantity));
            $data->description = $req->description;
            if ($req->source_ref == Constant::$REF_STOCK_IN) {
                // update stock journal                
                // $data->unit_price = $totalPrice / $req->quantity;
                $data->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
                $po = Po::find($data->reference_id);
                if ($po) {
                    $oldPoQuantity = $po->quantity;
                    // update po
                    $po->quantity = $data->quantity;
                    $po->unit_price = $data->unit_price;
                    $po->total_amount = $totalPrice;
                    $po->payment_method_id = $req->payment_method_id;
                    $po->description = $data->description;

                    $amountRaw = isset($req->amount) ? $req->amount : 0;
                    $isPercent = isset($req->is_percent) ? $req->is_percent : 0;

                    if ($isPercent == 1) {
                        $couponAmount = $amountRaw / 100;
                    } else {
                        $couponAmount = str_replace(['.', ','], ['', ''], $amountRaw);
                    }

                    $po->is_percent = $isPercent;
                    $po->amount = $couponAmount;

                    $po->save();
                    // update inventory
                    $inventory = Inventory::where('product_material_id', $po->product_material_id)->first();
                    if ($inventory) {
                        $oldInventoryQuantity = $inventory->quantity - $oldPoQuantity;

                        $inventory->unit_price = $po->unit_price;
                        $inventory->quantity = $oldInventoryQuantity + $data->quantity;
                        $inventory->save();
                    }
                    // update total_unit_price
                    $ProductXProductMaterial = ProductXProductMaterial::where('product_material_id', $po->product_material_id)->first();
                    if ($ProductXProductMaterial) {
                        $ProductXProductMaterial->total_unit_price = $ProductXProductMaterial->quantity * $po->unit_price;
                        $ProductXProductMaterial->save();
                    }
                }
            } else if ($req->source_ref == Constant::$REF_STOCK_OUT) {
                $saleOrder = SaleOrder::find($data->reference_id);
                if ($saleOrder) {
                    // update sale order
                    $saleOrder->quantity = $data->quantity;
                    $saleOrder->description = $data->description;
                    $saleOrder->save();
                }
                // update inventory
                $inventory = Inventory::where('product_material_id', $data->product_material_id)->first();
                if ($inventory) {
                    $inventory->quantity = $inventory->quantity + $inventory->quantity - $data->quantity;
                    $inventory->save();
                }
            }
            $data->save();

            UomConversionHelper::updateConvertedStock($data->product_material_id);

            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil mengubah transaksi stok produk'
            ]);
        });
    }

    public function updatePrice(StockJournalUpdatePriceRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            $data = StockJournal::find($id);
            if (!$data)
                return response()->make('', 204);
            $totalPrice = str_replace(['.', ','], ['', ''], $req->total_price);
            // $data->quantity = $req->quantity;
            $data->description = $req->description;
            if ($req->source_ref == Constant::$REF_STOCK_IN) {
                // update stock journal                
                // $data->unit_price = $totalPrice / $req->quantity;
                $data->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
                $po = Po::find($data->reference_id);
                if ($po) {
                    // update po
                    // $po->quantity = $data->quantity;
                    $po->unit_price = $data->unit_price;
                    $po->total_amount = $totalPrice;
                    $po->payment_method_id = $req->payment_method_id;
                    $po->description = $data->description;

                    $amountRaw = isset($req->amount) ? $req->amount : 0;
                    $isPercent = isset($req->is_percent) ? $req->is_percent : 0;

                    if ($isPercent == 1) {
                        $couponAmount = $amountRaw / 100;
                    } else {
                        $couponAmount = str_replace(['.', ','], ['', ''], $amountRaw);
                    }

                    $po->is_percent = $isPercent;
                    $po->amount = $couponAmount;

                    $po->save();
                    // // update inventory
                    // $inventory = Inventory::where('product_material_id', $po->product_material_id)->first();
                    // if ($inventory) {
                    //     $inventory->unit_price = $po->unit_price;
                    //     $inventory->quantity = $inventory->quantity - $inventory->quantity + $po->quantity;
                    //     $inventory->save();
                    // }
                    // update total_unit_price
                    // $ProductXProductMaterial = ProductXProductMaterial::where('product_material_id', $po->product_material_id)->first();
                    // if ($ProductXProductMaterial) {
                    //     $ProductXProductMaterial->total_unit_price = $ProductXProductMaterial->quantity * $po->unit_price;
                    //     $ProductXProductMaterial->save();
                    // }
                }
            } else if ($req->source_ref == Constant::$REF_STOCK_OUT) {
                $saleOrder = SaleOrder::find($data->reference_id);
                if ($saleOrder) {
                    // update sale order
                    $saleOrder->quantity = $data->quantity;
                    $saleOrder->description = $data->description;
                    $saleOrder->save();
                }
                // update inventory
                $inventory = Inventory::where('product_material_id', $data->product_material_id)->first();
                if ($inventory) {
                    $inventory->quantity = $inventory->quantity + $inventory->quantity - $data->quantity;
                    $inventory->save();
                }
            }
            $data->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil mengubah harga pembelian stok produk'
            ]);
        });
    }
}
