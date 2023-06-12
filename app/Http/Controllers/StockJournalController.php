<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Http\Requests\StockJournalRequest;
use App\Models\Inventory;
use App\Models\Po;
use App\Models\ProductXProductMaterial;
use App\Models\StockJournal;
use Illuminate\Support\Facades\DB;

class StockJournalController extends Controller
{

    // update
    public function update(StockJournalRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            // update stock journal
            $data = StockJournal::find($id);
            if (!$data)
                return response()->make('', 204);
            $totalPrice = str_replace(['.', ','], ['', ''], $req->total_price);
            $data->quantity = $req->quantity;
            $data->unit_price = $totalPrice / $req->quantity;
            $data->description = $req->description;
            $data->save();
            if ($req->source_ref == Constant::$REF_STOCK_IN) {
                $po = Po::find($data->reference_id);
                if ($po) {
                    // update po
                    $po->quantity = $data->quantity;
                    $po->unit_price = $data->unit_price;
                    $po->total_amount = $totalPrice;
                    $po->payment_method_id = $req->payment_method_id;
                    $po->description = $data->description;
                    $po->save();
                    // update inventory
                    $inventory = Inventory::where('product_material_id', $po->product_material_id)->first();
                    if ($inventory) {
                        $inventory->unit_price = $po->unit_price;
                        $inventory->quantity = $inventory->quantity - $inventory->quantity + $po->quantity;
                        $inventory->save();
                    }
                    // update total_unit_price
                    $ProductXProductMaterial = ProductXProductMaterial::where('product_material_id', $po->product_material_id)->first();
                    if ($ProductXProductMaterial) {
                        $ProductXProductMaterial->total_unit_price = ($ProductXProductMaterial->quantity * $po->unit_price);
                        $ProductXProductMaterial->save();
                    }
                }
            } else if ($req->source_ref == Constant::$REF_STOCK_OUT) {
                // update inventory
                $inventory = Inventory::where('product_material_id', $data->product_material_id)->first();
                if ($inventory) {
                    $inventory->quantity = $inventory->quantity + $inventory->quantity - $data->quantity;
                    $inventory->save();
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil mengubah transaksi stok produk'
            ]);
        });
    }

}
