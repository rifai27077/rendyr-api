<?php

namespace App\Http\Controllers;

use App\Helpers\StockJournalHelper;
use App\Models\DetailStockOpname;
use App\Models\Inventory;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class StockOpnameController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'employee_id' => 'required',
            'checking_date' => 'date|required',
            // 'loss_quantity' => 'required|numeric',
            // 'loss_amount' => 'nullable|numeric'

        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'after' => 'Kolom :attriubute harus sesudah tanggal berlaku'
        ], [
            'employee_id' => 'Pegawai',
            'checking_date' => 'Tanggal',
            'loss_quantity' => 'Total Kerugian',
            'loss_amount' => 'Jumlah Kerugian'
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            // Query
            $data = StockOpname::with('employee')->where([['outlet_id', $req->outlet_id], ['is_product_or_material', 1]]);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->where('checking_date', '>=', Carbon::parse($req->startDate)->hour(0)->format('Y-m-d H:i:s'))->where('checking_date', '<=', Carbon::parse($req->endDate)->hour(23)->format('Y-m-d H:i:s'));
            }
            if ($req->has('report') && $req->report != '') {
                if ($req->report == true) {

                    $data->where('status', 1);
                }
            }
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'stock-opname';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('employee_name', function ($data) use ($req) {

                    $name = $data->employee->name;
                    return $name;
                })
                ->addColumn('status_name', function ($data) use ($req) {

                    $status = "Open";
                    if ($data->status == 0) {
                        $status = "Open";
                    } else {
                        $status = "Selesai";
                    }
                    return $status;
                })
                ->addColumn('quantity', function ($data) use ($req) {

                    $qty = DetailStockOpname::where('stock_opname_id', $data->id)->count();
                    $qty = $qty . " Item";
                    return $qty;
                })
                ->addColumn('loss_amount', function ($data) use ($req) {
                    $amount =  DetailStockOpname::where('stock_opname_id', $data->id)->get();
                    $loss = 0;
                    // dd($amount);

                    for ($a = 0; $a < count($amount); $a++) {
                        if ($amount[$a]->difference_stock < 0) {
                            // dd(abs($amount[$a]->difference_stock)*$amount[$a]->sale_order);
                            $loss = $loss + ($amount[$a]->difference_stock * $amount[$a]->sale_price);
                        }
                    }
                    return number_format($loss);
                })
                ->addColumn('loss_quantityMinus', function ($data) use ($req) {
                    $amount =  DetailStockOpname::where('stock_opname_id', $data->id)->get();
                    $qty = 0;
                    // dd($amount);

                    for ($a = 0; $a < count($amount); $a++) {
                        if ($amount[$a]->difference_stock < 0) {
                            // dd(abs($amount[$a]->difference_stock)*$amount[$a]->sale_order);
                            $qty = $qty + $amount[$a]->difference_stock;
                        }
                    }
                    return $qty;
                })
                ->addColumn('loss_quantityPlus', function ($data) use ($req) {
                    $amount =  DetailStockOpname::where('stock_opname_id', $data->id)->get();
                    $qty = 0;
                    // dd($amount);

                    for ($a = 0; $a < count($amount); $a++) {
                        if ($amount[$a]->difference_stock > 0) {
                            // dd(abs($amount[$a]->difference_stock)*$amount[$a]->sale_order);
                            $qty = $qty + $amount[$a]->difference_stock;
                        }
                    }
                    return $qty;
                })
                ->editColumn('checking_date', function ($data) {
                    return date('d-m-Y', strtotime($data->checking_date));
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Data
    public function indexProduct(Request $req)
    {
        try {

            // Query
            $data = StockOpname::with('employee')->where([['outlet_id', $req->outlet_id], ['is_product_or_material', 0]]);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->where('checking_date', '>=', Carbon::parse($req->startDate)->hour(0)->format('Y-m-d H:i:s'))->where('checking_date', '<=', Carbon::parse($req->endDate)->hour(23)->format('Y-m-d H:i:s'));
            }
            if ($req->has('report') && $req->report != '') {
                if ($req->report == true) {

                    $data->where('status', 1);
                }
            }
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'stock-opname';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('employee_name', function ($data) use ($req) {

                    $name = $data->employee->name;
                    return $name;
                })
                ->addColumn('status_name', function ($data) use ($req) {

                    $status = "Open";
                    if ($data->status == 0) {
                        $status = "Open";
                    } else {
                        $status = "Selesai";
                    }
                    return $status;
                })
                ->addColumn('quantity', function ($data) use ($req) {

                    $qty = DetailStockOpname::where('stock_opname_id', $data->id)->count();
                    $qty = $qty . " Item";
                    return $qty;
                })
                ->addColumn('loss_amount', function ($data) use ($req) {
                    $amount =  DetailStockOpname::where('stock_opname_id', $data->id)->get();
                    $loss = 0;
                    // dd($amount);

                    for ($a = 0; $a < count($amount); $a++) {
                        if ($amount[$a]->difference_stock < 0) {
                            // dd(abs($amount[$a]->difference_stock)*$amount[$a]->sale_order);
                            $loss = $loss + ($amount[$a]->difference_stock * $amount[$a]->sale_price);
                        }
                    }
                    return number_format($loss);
                })
                ->addColumn('loss_quantityMinus', function ($data) use ($req) {
                    $amount =  DetailStockOpname::where('stock_opname_id', $data->id)->get();
                    $qty = 0;
                    // dd($amount);

                    for ($a = 0; $a < count($amount); $a++) {
                        if ($amount[$a]->difference_stock < 0) {
                            // dd(abs($amount[$a]->difference_stock)*$amount[$a]->sale_order);
                            $qty = $qty + $amount[$a]->difference_stock;
                        }
                    }
                    return $qty;
                })
                ->addColumn('loss_quantityPlus', function ($data) use ($req) {
                    $amount =  DetailStockOpname::where('stock_opname_id', $data->id)->get();
                    $qty = 0;
                    // dd($amount);

                    for ($a = 0; $a < count($amount); $a++) {
                        if ($amount[$a]->difference_stock > 0) {
                            // dd(abs($amount[$a]->difference_stock)*$amount[$a]->sale_order);
                            $qty = $qty + $amount[$a]->difference_stock;
                        }
                    }
                    return $qty;
                })
                ->editColumn('checking_date', function ($data) {
                    return date('d-m-Y', strtotime($data->checking_date));
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSummary(Request $req)
    {


        $data = new DetailStockOpname();
        $data = $data->where('outlet_id', $req->outlet_id);

        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->where('checking_date', '>=', Carbon::parse($req->startDate)->hour(0)->format('Y-m-d H:i:s'))->where('checking_date', '<=', Carbon::parse($req->endDate)->hour(23)->format('Y-m-d H:i:s'));
        }
        $data = $data->get();

        $amount = 0;
        $qtyPlus = 0;
        $qtyMinus = 0;
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]->difference_stock < 0) {
                $amount = $amount + ($data[$i]->sale_price * $data[$i]->difference_stock);
                $qtyMinus = $qtyMinus + $data[$i]->difference_stock;
            } else {
                $qtyPlus = $qtyPlus + $data[$i]->difference_stock;
            }
        }

        // dd($amount,$qty);
        $items = [
            'amount' => $amount,
            'quantityPlus' => $qtyPlus,
            'quantityMinus' => $qtyMinus
        ];
        // dd($items);
        return response()->json($items);
    }



    // Get Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = StockOpname::with('employee')->where('outlet_id', $req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {

            // Query Data
            $data = StockOpname::with('employee')->where([
                ['id', $id]
            ])->first();
            $data->employee_name = $data->employee->name;
            $data->employee_name_display = $data->employee->name . " (" . $data->employee->userXRole->role->name . ")";
            $detailStockOpname = DetailStockOpname::where('stock_opname_id', $id)->count();
            $data->item_amount = $detailStockOpname;
            $data->outlet_image = $data->outlet->image ?? '';

            if ($data->status == 0) {
                $data->status_name = "Open";
            } else {
                $data->status_name = "Selesai";
            }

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

        try {

            // Query Insert Data
            $StockOpname = new StockOpname;
            $StockOpname->outlet_id = $req->outlet_id;
            $StockOpname->employee_id = $req->employee_id;
            $StockOpname->checking_date = $req->checking_date;
            $StockOpname->is_product_or_material = 1;
            $StockOpname->status = 0;
            $StockOpname->save();

            $product = json_decode($req->product);

            for ($a = 0; $a < count($product); $a++) {

                $productMaterial = Inventory::where('id', $product[$a]->inventory_id)->with('productMaterial')->first();

                $productData = new DetailStockOpname;
                $productData->outlet_id = $product[$a]->outlet_id;
                $productData->stock_opname_id = $StockOpname->id;
                $productData->product_material_id = $product[$a]->inventory_id;
                $productData->checking_date = $req->checking_date;
                $productData->current_stock = $product[$a]->current_stock;
                $productData->checking_stock = $product[$a]->checking_stock;
                $productData->difference_stock = $product[$a]->difference_stock;
                $productData->sale_price = $productMaterial["unit_price"];
                $productData->description = $product[$a]->description;
                $productData->save();
            }

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $StockOpname->id,
                'name' => $StockOpname->name
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    
    // // Store Data
    // public function store(Request $req)
    // {
    //     // Validasi Data
    //     $validator = $this->validation($req);

    //     // Gagal
    //     if ($validator->fails()) {
    //         return response()->json($validator->errors(), 422);
    //     }

    //     try {

    //         // Query Insert Data
    //         $StockOpname = new StockOpname;
    //         $StockOpname->outlet_id = $req->outlet_id;
    //         $StockOpname->employee_id = $req->employee_id;
    //         $StockOpname->checking_date = $req->checking_date;
    //         $StockOpname->is_product_or_material = 1;
    //         $StockOpname->status = 0;
    //         $StockOpname->save();

    //         $product = json_decode($req->product);

    //         for ($a = 0; $a < count($product); $a++) {

    //             $productMaterial = Inventory::where('id', $product[$a]->inventory_id)->with('productMaterial')->first();

    //             $productData = new DetailStockOpname;
    //             $productData->outlet_id = $product[$a]->outlet_id;
    //             $productData->stock_opname_id = $StockOpname->id;
    //             $productData->product_material_id = $product[$a]->inventory_id;
    //             $productData->checking_date = $req->checking_date;
    //             $productData->current_stock = $product[$a]->current_stock;
    //             $productData->checking_stock = $product[$a]->checking_stock;
    //             $productData->difference_stock = $product[$a]->difference_stock;
    //             $productData->sale_price = $productMaterial["unit_price"];
    //             $productData->description = $product[$a]->description;
    //             $productData->save();
    //         }

    //         // Return Success Message
    //         return response()->json([
    //             'title' => 'success',
    //             'message' => 'Berhasil Menambah Data!',
    //             'id' => $StockOpname->id,
    //             'name' => $StockOpname->name
    //         ]);
    //     } catch (\Exception $e) {

    //         // Return Exception Message
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }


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

            // Query Update Data
            $StockOpname = StockOpname::find($id);
            $StockOpname->outlet_id = $req->outlet_id;
            $StockOpname->employee_id = $req->employee_id;
            $StockOpname->checking_date = $req->checking_date;
            $StockOpname->status = 1;
            $StockOpname->save();

            $dataProduct = DetailStockOpname::with('product')->where('stock_opname_id', $id)->get();

            foreach ($dataProduct as $val) {
                // dd($val);
                StockJournalHelper::storeFromStockOpname($val);

                if ($val->difference_stock != 0) {
                    $inventory = Inventory::find($val->product_material_id);
                    $inventory->outlet_id = $val->outlet_id;
                    $inventory->product_material_id = $val->product_material_id;
                    $inventory->uom_id = $val->product->uom_id;
                    $inventory->unit_price = $val->unit_price;
                    $inventory->quantity = $val->checking_stock;
                    $inventory->save();
                }
            }

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $StockOpname->id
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

            // Delete Data
            $stock = StockOpname::whereId($id)->first();

            // $inventory = Inventory::find($stock->inventory_id);
            // $inventory->outlet_id = $inventory->outlet_id;
            // $inventory->product_material_id = $inventory->product_material_id;
            // $inventory->uom_id = $inventory->uom_id;
            // $inventory->unit_price = $inventory->unit_price;
            // $inventory->quantity = $inventory->quantity - $stock->difference_stock;
            // $inventory->save();

            $stock->delete();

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
