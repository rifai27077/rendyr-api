<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Models\DetailSellingReturn;
use App\Models\ExchangeReturn;
use App\Models\Inventory;
use App\Models\Product;
use App\Helpers\ProductHelper;
use App\Http\Requests\SellingReturnRequest;
use App\Models\ProductXProductMaterial;
use App\Models\ReturnStock;
use App\Models\SellingReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class SellingReturnController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = SellingReturn::with('stockReturn')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->whereDate('return_date', '>=', $req->startDate)
                ->whereDate('return_date', '<=', $req->endDate);
        } else {
            $data = $data->whereDate('return_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d'))
                ->whereDate('return_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d'));
        }
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('return_date', function ($data) {
                return date('d-m-Y', strtotime($data->return_date));
            })
            ->editColumn('no_return', function ($data) {
                return $data->id ?? "";
            })
            ->editColumn('quantity', function ($data) {
                $quantity = $data->return_quantity ?? "";
                return $quantity . " Pcs";
            })
            ->editColumn('amount_display', function ($data) {
                return number_format($data->return_amount, 0, null, '.');
            })
            ->editColumn('return_reason_type_name', function ($data) {
                // reason type
                // 1 = rusak
                // 2 = Tidak sesuai
                // 3 = Lainnya (get from notes)
                if ($data->return_reason_type == 1) {
                    return "Rusak";
                } else if ($data->return_reason_type == 2) {
                    return "Tidak Sesuai";
                } else {
                    return $data->notes ?? "";
                }
            })
            ->editColumn('return_solution_type_name', function ($data) {
                // solution type
                // 1 = penukaran dengan barang senilai
                // 2 = voucher untuk transaksi selanjutanya
                // 3 = pengebalian dana
                if ($data->return_solution_type == 1) {
                    return "Penukaran Barang";
                } else if ($data->return_solution_type == 2) {
                    return "Voucher";
                } else {
                    return "Pengembalian Dana";
                }
            })
            ->make(true);
    }

    // fetch
    public function fetch()
    {
        $data = SellingReturn::all();
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = SellingReturn::with(
            'detailSellingReturn.product',
            'detailSellingReturn.payment',
            'detailSellingReturn.paymentDetail',
            'outlet',
            'sellingExchange'
        )->find($id);
        if (!$data)
            return response()->make('', 204);
        if ($data->sellingExchange) {
            $data->sellingExchange->transform(function (ExchangeReturn $content) {
                $content->product_name = Product::select('name')->find($content->product_id)->name ?? '';
                $content->product_stock = ProductHelper::getStock(null, $content->product_id);
                return collect($content);
            });
        }
        if ($data->return_reason_type == 1) {
            $data->reason_display =  "Rusak";
        } else if ($data->return_reason_type == 2) {
            $data->reason_display =  "Tidak Sesuai";
        } else {
            $data->reason_display =  $data->notes ?? "";
        }
        if ($data->return_solution_type == 1) {
            $data->solution_display =  "Penukaran Barang";
        } else if ($data->return_solution_type == 2) {
            $data->solution_display =  "Voucher";
        } else {
            $data->solution_display =  "Pengembalian Dana";
        }
        // response
        return response()->json($data);
    }

    // store
    public function store(SellingReturnRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $parent = new SellingReturn();
            $parent->outlet_id = $req->outlet_id;
            $parent->return_date = $req->returnDate;
            $parent->return_amount = $req->amount;
            $parent->return_quantity = $req->quantity;
            $parent->return_reason_type = $req->reason;
            $parent->return_solution_type = $req->solution;
            $parent->notes = $req->has('notes') ? $req->notes : '';
            $parent->save();
            $data_item = json_decode($req->item_return);
            $data_item_exchange = [];
            if ($req->has('item_exchange'))
                $data_item_exchange = json_decode($req->item_exchange);
            // insert detail
            foreach ($data_item as $key => $val) {
                $detailSellingReturn = new DetailSellingReturn();
                $detailSellingReturn->selling_return_id = $parent->id;
                $detailSellingReturn->outlet_id = $req->outlet_id;
                $detailSellingReturn->payment_id = $req->payment_id;
                $detailSellingReturn->payment_detail_id = $val->payment_detail_id;
                $detailSellingReturn->product_id = $val->product_id;
                $detailSellingReturn->quantity = $val->qty_return;
                $detailSellingReturn->amount = $val->final_amount;
                $detailSellingReturn->save();
                // check if product not broke
                if ($parent->return_reason_type != 1 && $val->qty_return != 0) {
                    // insert to stock return
                    $stockReturn = new ReturnStock();
                    $stockReturn->outlet_id = $req->outlet_id;
                    $stockReturn->selling_return_id = $parent->id;
                    $stockReturn->quantity = $val->qty_return;
                    $stockReturn->is_return_to_stock = 0;
                    $stockReturn->save();
                }
            }
            // insert exchange return
            foreach ($data_item_exchange as $key => $val) {
                $itemExchange = new ExchangeReturn();
                $itemExchange->selling_return_id = $parent->id;
                $itemExchange->outlet_id = $req->outlet_id;
                $itemExchange->product_id = $val->product_id;
                $itemExchange->quantity = $val->qty_exchange;
                $itemExchange->amount = $val->final_amount_exchange;
                $itemExchange->save();
                $product = Product::find($val->product_id);
                // get product material
                $material = ProductXProductMaterial::where('product_id', $val->product_id)->get();
                foreach ($material as $key => $value) {
                    $dataStore = [
                        "outlet_id" => $req->outlet_id,
                        "product_material_id" => $value->product_material_id,
                        "reference_id" => $value->id,
                        "quantity" => $val->qty_exchange,
                        "sale_price" => $product->sales_price,
                        "transaction_date" => Carbon::now()
                    ];
                    // insert data into inventory
                    $inventory = Inventory::find($value->product_material_id);
                    $inventory->outlet_id = $req->outlet_id;
                    $inventory->product_material_id = $value->product_material_id;
                    $inventory->uom_id = $inventory->uom_id;
                    $inventory->unit_price = $product->sales_price;
                    $inventory->quantity = intVal($inventory->quantity) - (intVal($val->qty_exchange) * intVal($value->quantity));
                    $inventory->save();
                    StockJournalHelper::storeFromExchangeReturn($dataStore);
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
            ]);
        });
    }

    // update
    public function update(SellingReturnRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            $parent = SellingReturn::find($id);
            if (!$parent)
                return response()->make('', 204);
            $detail = ExchangeReturn::where('selling_return_id', $id);
            // return back stock
            foreach ($detail->get() as $index => $data) {
                // get data product
                $product = Product::find($data->product_id);
                if ($product) {
                    // get product material
                    $material = ProductXProductMaterial::where('product_id', $data->product_id)->get();
                    foreach ($material as $key => $value) {
                        $dataStore = [
                            "outlet_id" => $data->outlet_id,
                            "product_material_id" => $value->product_material_id,
                            "reference_id" => $value->id,
                            "quantity" => $data->quantity,
                            "transaction_date" => Carbon::now(),
                            "sale_price" => $product->sales_price,
                        ];
                        // insert data into inventory
                        $inventory = Inventory::find($value->product_material_id);
                        $inventory->outlet_id = $data->outlet_id;
                        $inventory->product_material_id = $value->product_material_id;
                        $inventory->uom_id = $inventory->uom_id;
                        $inventory->unit_price = $product->sales_price;
                        $inventory->quantity = intVal($inventory->quantity) + intVal($data->quantity) * intVal($value->quantity);
                        $inventory->save();
                        StockJournalHelper::storeFromSellingReturn($dataStore);
                    }
                }
            }
            // delete old related data
            $detail->delete();
            DetailSellingReturn::where('selling_return_id', $id)->delete();
            ReturnStock::where('selling_return_id', $id)->delete();
            // update selling return
            $parent->outlet_id = $req->outlet_id;
            $parent->return_date = $req->returnDate;
            $parent->return_amount = $req->amount;
            $parent->return_quantity = $req->quantity;
            $parent->return_reason_type = $req->reason;
            $parent->return_solution_type = $req->solution;
            $parent->notes = $req->notes ?? "";
            $parent->save();
            $data_item = json_decode($req->item_return);
            $data_item_exchange = json_decode($req->item_exchange);
            foreach ($data_item as $val) {
                $detailSellingReturn = new DetailSellingReturn();
                $detailSellingReturn->selling_return_id = $parent->id;
                $detailSellingReturn->outlet_id = $req->outlet_id;
                $detailSellingReturn->payment_id = $req->payment_id;
                $detailSellingReturn->payment_detail_id = $val->payment_detail_id;
                $detailSellingReturn->product_id = $val->product_id;
                $detailSellingReturn->quantity = $val->qty_return;
                $detailSellingReturn->amount = $val->final_amount;
                $detailSellingReturn->save();
                // check if product not broke
                if ($parent->return_reason_type != 1 && $val->qty_return != 0) {
                    // insert to stock return
                    $stockReturn = new ReturnStock();
                    $stockReturn->outlet_id = $req->outlet_id;
                    $stockReturn->selling_return_id = $parent->id;
                    $stockReturn->quantity = $val->qty_return;
                    $stockReturn->is_return_to_stock = 0;
                    $stockReturn->save();
                }
            }
            foreach ($data_item_exchange as $val) {
                $qty = $val->qty_exchange;
                $itemExchange = new ExchangeReturn();
                $itemExchange->selling_return_id = $parent->id;
                $itemExchange->outlet_id = $req->outlet_id;
                $itemExchange->product_id = $val->product_id;
                $itemExchange->quantity = $qty;
                $itemExchange->amount = $val->final_amount_exchange;
                $itemExchange->save();
                $product = Product::find($val->product_id);
                // get product material
                $material = ProductXProductMaterial::where('product_id', $val->product_id)->get();
                foreach ($material as $value) {
                    $dataStore = [
                        "outlet_id" => $req->outlet_id,
                        "product_material_id" => $value->product_material_id,
                        "reference_id" => $value->id,
                        "quantity" => $qty,
                        "sale_price" => $product->sales_price,
                        "transaction_date" => Carbon::now()
                    ];
                    // insert data into inventory
                    $inventory = Inventory::find($value->product_material_id);
                    $inventory->outlet_id = $req->outlet_id;
                    $inventory->product_material_id = $value->product_material_id;
                    $inventory->uom_id = $inventory->uom_id;
                    $inventory->unit_price = $product->sales_price;
                    $inventory->quantity = intVal($inventory->quantity) - (intVal($qty) * intVal($value->quantity));
                    $inventory->save();
                    StockJournalHelper::storeFromExchangeReturn($dataStore);
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $parent->id
            ]);
        });
    }

    // turn back stock
    public function turnBackStock(Request $req, $id)
    {
        $sellingReturn = SellingReturn::find($id);
        if (!$sellingReturn)
            return response()->make('', 204);
        return DB::transaction(function() use($req, $id, $sellingReturn) {
            $sellingReturn->is_return_to_stock = 1;
            $sellingReturn->save();
            // loop detail selling return
            $detail = DetailSellingReturn::where('selling_return_id', $id)->get();
            foreach ($detail as $data) {
                // get data product
                $product = Product::find($data->product_id);
                if ($product) {
                    // get product material
                    $material = ProductXProductMaterial::where('product_id', $data->product_id)->get();
                    foreach ($material as $key => $value) {
                        $dataStore = [
                            "outlet_id" => $req->outlet_id,
                            "product_material_id" => $value->product_material_id,
                            "reference_id" => $value->id,
                            "quantity" => $data->quantity,
                            "transaction_date" => Carbon::now(),
                            "sale_price" => $product->sales_price,
                        ];
                        // insert data into inventory
                        $inventory = Inventory::find($value->product_material_id);
                        $inventory->outlet_id = $req->outlet_id;
                        $inventory->product_material_id = $value->product_material_id;
                        $inventory->uom_id = $inventory->uom_id;
                        $inventory->unit_price = $product->sales_price;
                        $inventory->quantity = intVal($inventory->quantity) + intVal($data->quantity) * intVal($value->quantity);
                        $inventory->save();
                        StockJournalHelper::storeFromSellingReturn($dataStore);
                    }
                }
            }
            // update stock already back
            $rs = ReturnStock::where('selling_return_id', $id)->get();
            foreach ($rs as $vl) {
                $stock = ReturnStock::find($vl->id);
                if ($stock) {
                    $stock->is_return_to_stock = 1;
                    $stock->return_to_stock_date = Carbon::now()->format('Y-m-d H:i:s');
                    $stock->save();
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengembalikan Stok Produk',
            ]);
        });
    }

    // delete
    public function delete($id)
    {
        $sellingReturn = SellingReturn::find($id);
        if (!$sellingReturn)
            return response()->make('', 204);
        return DB::transaction(function () use($id, $sellingReturn) {
            $detailSellingReturn = DetailSellingReturn::where('selling_return_id', $id);
            $exchangeReturn = ExchangeReturn::where('selling_return_id', $id);
            $returnStock = ReturnStock::where('selling_return_id', $id);
            // delete selling return
            $sellingReturn->delete();
            // delete detail selling return
            $detailSellingReturn->delete();
            // loop exchange return data
            foreach ($exchangeReturn->get() as $data) {
                // get data product
                $product = Product::find($data->product_id);
                if ($product) {
                    // get product material
                    $material = ProductXProductMaterial::where('product_id', $data->product_id)->get();
                    foreach ($material as $value) {
                        $dataStore = [
                            "outlet_id" => $data->outlet_id,
                            "product_material_id" => $value->product_material_id,
                            "reference_id" => $value->id,
                            "quantity" => $data->quantity,
                            "transaction_date" => Carbon::now(),
                            "sale_price" => $product->sales_price,
                        ];
                        // insert data into inventory
                        $inventory = Inventory::find($value->product_material_id);
                        $inventory->outlet_id = $data->outlet_id;
                        $inventory->product_material_id = $value->product_material_id;
                        $inventory->uom_id = $inventory->uom_id;
                        $inventory->unit_price = $product->sales_price;
                        $inventory->quantity = intVal($inventory->quantity) + intVal($data->quantity) * intVal($value->quantity);
                        $inventory->save();
                        StockJournalHelper::storeFromSellingReturn($dataStore);
                    }
                }
            }
            // delete exchange return
            $exchangeReturn->delete();
            // delete return stock
            $returnStock->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        });
    }

}
