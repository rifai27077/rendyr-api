<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductXProductMaterial;
use App\Http\Requests\TransferStockRequest;
use App\Models\StockJournal;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TransferStockController extends Controller
{

    // store
    public function store(TransferStockRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $inventory = Inventory::where('product_material_id', $req->product_material_id)->first();
            if (!$inventory)
                return response()->make('', 204);
            // insert stock journal
            $stockJournal = new StockJournal();
            $stockJournal->outlet_id = $req->outlet_id;
            $stockJournal->product_material_id = $req->product_material_id;
            $stockJournal->source_ref = 3;
            $stockJournal->reference_id = $req->destination_outlet_id;
            $stockJournal->quantity = $req->quantity;
            $stockJournal->unit_price = $inventory->unit_price ?? 0;
            $stockJournal->description = "Stock Out Transfer";
            $stockJournal->in_out = 1;
            $stockJournal->transaction_date = Carbon::now()->format('Y-m-d');
            $stockJournal->save();
            if ($stockJournal->in_out == 1) {
                $inventory->quantity -= $stockJournal->quantity;
            } else {
                $inventory->quantity += $stockJournal->quantity;
            }
            // update stock
            $inventory->save();
            $product = Product::where([
                ['code', $req->code],
                ['outlet_id', $req->destination_outlet_id]
            ])->first();
            if (!$product)
                return response()->make('', 204);
            $destinationProductXProductMaterial = ProductXProductMaterial::where('product_id', $product->id)->first();
            if (!$destinationProductXProductMaterial)
                return response()->make('', 204);
            $destinationInventory = Inventory::where('product_material_id', $destinationProductXProductMaterial->product_material_id)->first();
            if (!$destinationInventory)
                return response()->make('', 204);
            // insert destination stock journal
            $destinationStockJournal = new StockJournal();
            $destinationStockJournal->outlet_id = $req->destination_outlet_id;
            $destinationStockJournal->product_material_id = $req->product_material_id;
            $destinationStockJournal->source_ref = 4;
            $destinationStockJournal->reference_id = $req->outlet_id;
            $destinationStockJournal->quantity = $req->quantity;
            $destinationStockJournal->unit_price = $inventory->unit_price ?? 0;
            $destinationStockJournal->description = "Stock In Transfer";
            $destinationStockJournal->in_out = 0;
            $destinationStockJournal->transaction_date = Carbon::now()->format('Y-m-d');
            $destinationStockJournal->save();
            if ($destinationStockJournal->in_out == 1) {
                $destinationInventory->quantity -= $destinationStockJournal->quantity;
            } else {
                $destinationInventory->quantity += $destinationStockJournal->quantity;
                $destinationInventory->unit_price = $inventory->unit_price;
            }

            // update destination stock
            $destinationInventory->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Transfer Stok!',
                'id' => $stockJournal->id
            ]);
        });
    }
}
