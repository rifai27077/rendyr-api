<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Models\Bank;
use App\Models\DetailSellingReturn;
use App\Models\ExchangeReturn;
use App\Models\Inventory;
use App\Models\ParentSellingReturn;
use App\Models\Product;
use App\Models\ProductXProductMaterial;
use App\Models\ReturnStock;
use App\Models\SellingReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SellingReturnController extends Controller
{

    // Validation
    public function validation($req)
    {

        $this->rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'returnDate' => 'required',
            'reason' => 'required',
            'solution' => 'required',
            'item_return' => 'required'
        ];

        return Validator::make($req->all(), $this->rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'numeric' => 'Kolom :attibute harus berupa angka',
            'min' => 'Kolom :attribute minimal 3 digit',
        ], [
            'returnDate' => 'Tanggal Retur',
            'reason' => 'Sebab Retur',
            'solution' => 'Klaim Retur',
            'item_return' => 'Item Order'
        ]);
    }


    // Get All Data
    // public function index(Request $req)
    // {
    //     try {

    //         // Query Data
    //         $data = new SellingReturn();
    //         if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
    //             // $data->WhereBetween('created_at', [$req->startDate, $req->endDate]);
    //             $data = $data->whereDate('return_date', '>=', $req->startDate);

    //             $data = $data->whereDate('return_date', '<=', $req->endDate);
    //         } else {
    //             $data = $data->whereDate('return_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d'));

    //             $data = $data->whereDate('return_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d'));
    //         }
    //         return DataTables::of($data->get())
    //             ->addIndexColumn()
    //             ->addColumn('action', function ($data) use ($req) {
    //                 $url = 'selling-returns';
    //                 $outlet_id = $req->outlet_id;
    //                 // $role_id = $req->role_id;
    //                 return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
    //             })
    //             ->editColumn('created_at', function ($data) {
    //                 return date('d-m-Y', strtotime($data->created_at));
    //             })
    //             ->editColumn('return_date', function ($data) {
    //                 return date('d-m-Y', strtotime($data->created_at));
    //             })
    //             ->editColumn('no_invoice', function ($data) {
    //                 return $data->payment->payment_code ?? "";
    //             })
    //             ->editColumn('product_name', function ($data) {
    //                 $product = $data->product->name ?? "";
    //                 return $product;
    //             })
    //             ->editColumn('quantity', function ($data) {
    //                 $quantity = $data->quantity ?? "";
    //                 $uom = $data->product->uom_name ?? "";
    //                 return $quantity . " " . $uom;
    //             })
    //             ->editColumn('return_reason_type', function ($data) {
    //                 // reason type
    //                 // 1 = rusak
    //                 // 2 = Tidak sesuai
    //                 // 3 = Lainnya (get from notes)

    //                 if ($data->return_reason_type == 1) {
    //                     return "Rusak";
    //                 } else if ($data->return_reason_type == 2) {
    //                     return "Tidak Sesuai";
    //                 } else {
    //                     return $data->notes ?? "";
    //                 }
    //             })
    //             ->editColumn('return_solution_type_name', function ($data) {
    //                 // solution type
    //                 // 1 = penukaran dengan barang senilai
    //                 // 2 = voucher untuk transaksi selanjutanya
    //                 // 3 = pengebalian dana

    //                 if ($data->return_solution_type == 1) {
    //                     return "Penukaran Barang";
    //                 } else if ($data->return_solution_type == 2) {
    //                     return "Voucher";
    //                 } else {
    //                     return "Pengembalian Dana";
    //                 }
    //             })

    //             ->rawColumns(['action'])
    //             ->make(true);
    //     } catch (\Exception $e) {

    //         // Return Exception Message
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }

    public function index(Request $req)
    {
        try {

            // Query Data
            $data = new SellingReturn;
            $data = $data->where('outlet_id', $req->outlet_id);
            $data = $data->with('stockReturn');
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                // $data->WhereBetween('created_at', [$req->startDate, $req->endDate]);
                $data = $data->whereDate('return_date', '>=', $req->startDate);

                $data = $data->whereDate('return_date', '<=', $req->endDate);
            } else {
                $data = $data->whereDate('return_date', '>=', Carbon::now()->startOfDay()->format('Y-m-d'));

                $data = $data->whereDate('return_date', '<=', Carbon::now()->endOfDay()->format('Y-m-d'));
            }
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'selling-returns';
                    $outlet_id = $req->outlet_id;
                    // $role_id = $req->role_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('return_date', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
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

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get All Bank Data
    public function fetch()
    {
        try {

            // Query Data
            $data = SellingReturn::all();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Row Data
    public function get($id)
    {
        try {

            // Query Data
            $data = SellingReturn::whereId($id)->with('detailSellingReturn', 'detailSellingReturn.product', 'detailSellingReturn.payment', 'detailSellingReturn.paymentDetail', 'sellingExchange', 'outlet', 'sellingExchange.product')->first();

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


            // foreach ($data->detailSellingReturn as $key => $val) {
            //     if ($val->return_reason_type == 1) {
            //         $val->reason_display =  "Rusak";
            //     } else if ($val->return_reason_type == 2) {
            //         $val->reason_display =  "Tidak Sesuai";
            //     } else {
            //         $val->reason_display =  $val->notes ?? "";
            //     }

            //     if ($val->return_solution_type == 1) {
            //         $val->solution_display =  "Penukaran Barang";
            //     } else if ($val->return_solution_type == 2) {
            //         $val->solution_display =  "Voucher";
            //     } else {
            //         $val->solution_display =  "Pengembalian Dana";
            //     }
            // }


            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Store Data
    public function store(Request $req)
    {

        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }


        // Berhasil
        try {

            // Query Insert Data
            $parent = new SellingReturn();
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


            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',

            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $detail = ExchangeReturn::where('selling_return_id', $id);
            $det = $detail->get();

            // return back stock
            foreach ($det as $index => $data) {
                // get data product
                $product = Product::find($data->product_id);
                // get product material
                $material = ProductXProductMaterial::where('product_id', $data->product_id)->get();

                foreach ($material as $key => $value) {
                    $dataStore = [
                        "outlet_id" => $data->outlet_id,
                        "product_material_id" => $value->product_material_id,
                        "reference_id" => $value->id,
                        "quantity" => $data->quantity,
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

            // delete some related data
            $detail->delete();
            DetailSellingReturn::where('selling_return_id', $id)->delete();
            ReturnStock::where('selling_return_id', $id)->delete();

            // Query Update Data
            $parent = SellingReturn::find($id);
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

            foreach ($data_item_exchange as $key => $val) {
                $qty = $val->qty_exchange ;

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

                foreach ($material as $key => $value) {
                    $dataStore = [
                        "outlet_id" => $req->outlet_id,
                        "product_material_id" => $value->product_material_id,
                        "reference_id" => $value->id,
                        "quantity" => $qty,
                        "sale_price" => $product->sales_price,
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

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $parent->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update Data
    public function turnBackStock(Request $req, $id)
    {
        // Berhasil
        try {
            // get detail retur data
            $detail = DetailSellingReturn::where('selling_return_id', $id)->get();

            foreach ($detail as $index => $data) {
                // get data product
                $product = Product::find($data->product_id);
                // get product material
                $material = ProductXProductMaterial::where('product_id', $data->product_id)->get();

                foreach ($material as $key => $value) {
                    $dataStore = [
                        "outlet_id" => $req->outlet_id,
                        "product_material_id" => $value->product_material_id,
                        "reference_id" => $value->id,
                        "quantity" => $data->quantity,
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

            // update selling return
            $sr = SellingReturn::find($id);
            $sr->is_return_to_stock = 1;
            $sr->update();

            // get data return stock
            $rs = ReturnStock::where('selling_return_id', $id)->get();

            // update stock already back
            foreach ($rs as $in => $vl) {
                $stock = ReturnStock::find($vl->id);
                $stock->is_return_to_stock = 1;
                $stock->return_to_stock_date = Carbon::now()->format('Y-m-d H:i:s');
                $stock->update();
            }


            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengembalikan Stok Produk',

            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Delete Data
    public function delete($id)
    {
        try {

            // // Delete Data
            // $data = SellingReturn::whereId($id);
            // $selling = $data->first();

            // $parent =  ParentSellingReturn::whereId($selling->parent_selling_id);
            // $idParent = $parent->first();
            // $idParent = $idParent->id;

            // // check data children form parent still exist
            // $exist = SellingReturn::where('parent_selling_id', $idParent)->count();
            // if ($exist <= 1) {
            //     // delete parent
            //     $parent->delete();
            // }
            // // delete stock
            // if ($selling->return_reason_type != 1) {
            //     ReturnStock::where('selling_return_id', $selling->id)->delete();
            // }
            // // delete data
            // $data->delete();

            // delete data
            SellingReturn::whereId($id)->delete();
            DetailSellingReturn::where('selling_return_id', $id)->delete();
            $detail = ExchangeReturn::where('selling_return_id', $id);
            $det = $detail->get();

            foreach ($det as $index => $data) {
                // get data product
                $product = Product::find($data->product_id);
                // get product material
                $material = ProductXProductMaterial::where('product_id', $data->product_id)->get();

                foreach ($material as $key => $value) {
                    $dataStore = [
                        "outlet_id" => $data->outlet_id,
                        "product_material_id" => $value->product_material_id,
                        "reference_id" => $value->id,
                        "quantity" => $data->quantity,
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

            $detail->delete();

            ReturnStock::where('selling_return_id', $id)->delete();



            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
