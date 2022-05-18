<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductXProductMaterial;
use App\Models\SaleOrder;
use App\Models\StockJournal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class TransferStockController extends Controller
{

    // Validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'destination_outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'product_material_id' => 'required|numeric|exists:App\Models\ProductMaterial,id',
            'quantity' => 'required|numeric',
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'numeric' => 'Kolom :attribute harus berupa angka',
        ], [
            'product_material_id' => 'produk',
            'destination_outlet_id' => 'outlet',
            'quantity' => 'jumlah'
        ]);
    }

    // Store
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            return DB::transaction(function () use ($req) {

                // dd('sampai sini');
                // if ($req->unit_price == "") {
                //     $req->unit_price = 0;
                // }
                // Query Insert Data
                // Stock Out
                $inventory = Inventory::where('product_material_id', $req->product_material_id)->first();
                // dd($inventory);
                $stockJournal = new StockJournal();
                $stockJournal->outlet_id = $req->outlet_id;
                $stockJournal->product_material_id = $req->product_material_id;
                $stockJournal->source_ref = 3;
                $stockJournal->reference_id = $req->destination_outlet_id;
                $stockJournal->quantity = $req->quantity;
                $stockJournal->unit_price = $inventory->unit_price ?? 0;
                $stockJournal->description = "Stock Out Transfer";
                $stockJournal->in_out = 1;
                $stockJournal->save();

                // dd($stockJournal);

                if($stockJournal->in_out == 1){
                    $inventory->quantity -= $stockJournal->quantity;
                }else{
                    $inventory->quantity += $stockJournal->quantity;
                }
                $inventory->save();

                // dd('sampai stok kelua');
                // Receive Stok
                $product = Product::where([
                    ['code', $req->code],
                    ['outlet_id', $req->destination_outlet_id]
                ])->first();

                // dd($product);

                $destinationProductXProductMaterial = ProductXProductMaterial::where('product_id', $product->id)->first();
                $destinationInventory = Inventory::where('product_material_id', $destinationProductXProductMaterial->product_material_id)->first();
                $destinationStockJournal = new StockJournal();
                $destinationStockJournal->outlet_id = $req->destination_outlet_id;
                $destinationStockJournal->product_material_id = $req->product_material_id;
                $destinationStockJournal->source_ref = 4;
                $destinationStockJournal->reference_id = $req->outlet_id;
                $destinationStockJournal->quantity = $req->quantity;
                $destinationStockJournal->unit_price = $destinationInventory->unit_price ?? 0;
                $destinationStockJournal->description = "Stock In Transfer";
                $destinationStockJournal->in_out = 0;
                $destinationStockJournal->save();

                if($destinationStockJournal->in_out == 1){
                    $destinationInventory->quantity -= $destinationStockJournal->quantity;
                }else{
                    $destinationInventory->quantity += $destinationStockJournal->quantity;
                }
                $destinationInventory->save();

                // Return Success Message
                return response()->json([
                    'title' => 'success',
                    'message' => 'Berhasil Transfer Stok!',
                    'id' => $stockJournal->id
                ]);
            });
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
