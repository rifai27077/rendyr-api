<?php

namespace App\Http\Controllers;

use App\Models\DetailStockOpname;
use App\Models\Inventory;
use App\Models\StockOpname;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class DetailStockOpnameController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'inventory_id' => 'required|exists:inventories,id',
            'checking_date' => 'date',
            'current_stock' => 'required|numeric',
            'checking_stock' => 'required|numeric',
            'difference_stock' => 'required|numeric',
            'description' => 'nullable'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'after' => 'Kolom :attriubute harus sesudah tanggal berlaku'
        ], [
            'inventory_id' => 'Produk',
            'checking_date' => 'Tanggal',
            'current_stock' => 'Stok Saat Ini',
            'checking_stock' => 'Stok Dicek',
            'difference_stock' => 'Selisih',
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            // Query
            $data = DetailStockOpname::with('product');
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'stock-opname';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('product_name', function ($data) use ($req) {
                    $name = $data->product->productMaterial->name;
                    return $name;
                })
                ->addColumn('uom', function ($data) use ($req) {
                    return $data->product->uom->name;
                })
                ->addColumn('current_stock', function ($data) use ($req) {
                    $current = $data->current_stock;
                    return $current;
                })
                ->addColumn('checking_stock', function ($data) use ($req) {
                    return $data->checking_stock;
                })
                ->addColumn('difference_stock', function ($data) use ($req) {
                    return $data->difference_stock;
                })

                // ->addColumn('description', function($data) use($req) {
                //     return $data->description;
                // })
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


    // Get Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = DetailStockOpname::with('product')->where('outlet_id', $req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getSummary(Request $req, $id)
    {

        $stock = StockOpname::find($id);

        $data = new DetailStockOpname();
        $data = $data->where('outlet_id', $req->outlet_id);
        $data = $data->where('stock_opname_id', $id);

        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->where('checking_date', '>=', Carbon::parse($req->startDate)->hour(0)->format('Y-m-d H:i:s'))->where('checking_date', '<=', Carbon::parse($req->endDate)->hour(23)->format('Y-m-d H:i:s'));
        }
        $data = $data->get();

        $amount = 0;
        $qtyPlus = 0;
        $qtyMinus = 0;
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]->difference_stock < 0) {
                $amount = $amount + ($data[$i]->sale_price * abs($data[$i]->difference_stock));
                $qtyMinus = $qtyMinus + $data[$i]->difference_stock;
            } else {
                $qtyPlus = $qtyPlus + $data[$i]->difference_stock;
            }
        }

        // dd($amount,$qty);
        $items = [
            'amount' => $amount,
            'quantityPlus' => $qtyPlus,
            'quantityMinus' => $qtyMinus,
            'employee' => $stock->employee->name,
            'checking_date' => $stock->checking_date,
        ];
        // dd($items);
        return response()->json($items);
    }

    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {

            // Query Data
            $data = DetailStockOpname::with('product')->where([
                ['stock_opname_id', $id],
                ['outlet_id', $req->outlet_id]
            ])->first();

            // dd($data->product->productMaterial->name);
            $data->product_name = $data->product->productMaterial->name;
            $data->uom_name = $data->product->uom->name;

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get much Data
    public function getById(Request $req, $id)
    {
        try {

            // Query Data
            $data = DetailStockOpname::with('product')->where([
                ['stock_opname_id', $id],
                ['outlet_id', $req->outlet_id]
            ])->get();

            for ($a = 0; $a < count($data); $a++) {
                $data[$a]->product_name = $data[$a]->product->productMaterial->name;
                $data[$a]->uom_name = $data[$a]->product->uom->name;
                $data[$a]->display_sale_price = number_format($data[$a]->sale_price);
                $data[$a]->loss_sale =  number_format($data[$a]->sale_price * $data[$a]->difference_stock);
            }
            // dd($data->product->productMaterial->name);


            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get much Data
    public function getByStockId(Request $req, $id)
    {
        try {

            // Query Data
            $data = DetailStockOpname::with('product')->where([
                ['stock_opname_id', $id],
                ['product_material_id', $req->inventory],
                ['outlet_id', $req->outlet_id]
            ])->get();

            for ($a = 0; $a < count($data); $a++) {
                $data[$a]->product_name = $data[$a]->product->productMaterial->name;
                $data[$a]->uom_name = $data[$a]->product->uom->name;
                $data[$a]->display_sale_price = number_format($data[$a]->sale_price);
                if ($data[$a]->difference_stock < 0) {
                    $data[$a]->loss_sale =  number_format($data[$a]->sale_price * $data[$a]->difference_stock);
                } else {
                    $data[$a]->loss_sale = 0;
                }
            }

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get much Data
    public function getByIdDataTable(Request $req, $id)
    {
        try {
            // dd($id);

            // Query Data
            $data = DetailStockOpname::with('product')->where([
                ['stock_opname_id', $id],
                // ['outlet_id', $req->outlet_id]
            ]);

            // for ($a=0; $a < count($data) ; $a++) {
            //     $data[$a]->product_name = $data[$a]->product->productMaterial->name;
            //     $data[$a]->uom_name = $data[$a]->product->uom->name;
            // }
            // dd($data->product->productMaterial->name);

            // dd($req->outlet_id);

            return DataTables::of($data->get())
                ->addIndexColumn()

                // ->addColumn('action', function($data) use($req) {
                //     $url = 'stock-opname';
                //     $outlet_id = $req->outlet_id;
                //     return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                // })
                ->addColumn('product_name', function ($data) {
                    $name = "-";
                    $product = $data->product;
                    if ($product) {
                        if ($product->productMaterial)
                            $name = $product->productMaterial->name ?? "";
                    }
                    return $name;
                })
                ->addColumn('uom', function ($data) use ($req) {
                    return $data->product->uom->name ?? "";
                })
                ->addColumn('current_stock', function ($data) use ($req) {
                    $current = $data->current_stock;
                    return $current;
                })
                ->addColumn('checking_stock', function ($data) use ($req) {
                    return $data->checking_stock;
                })
                ->addColumn('difference_stock', function ($data) use ($req) {
                    return $data->difference_stock;
                })
                ->addColumn('sale_price', function ($data) use ($req) {
                    return number_format($data->sale_price);
                })
                ->addColumn('loss_sale', function ($data) use ($req) {

                    return number_format($data->sale_price * $data->difference_stock);
                })

                // ->addColumn('description', function($data) use($req) {
                //     return $data->description;
                // })
                ->editColumn('checking_date', function ($data) {
                    return date('d-m-Y', strtotime($data->checking_date));
                })

                ->rawColumns(['action'])
                ->make(true);

            // Return JSON
            // return response()->json($data);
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

        // dd($req);
        // Berhasil
        try {

            // Query Insert Data
            $productMaterial = Inventory::where('id', $req->inventory_id)->with('productMaterial')->first();
            $productData = new DetailStockOpname;
            $productData->outlet_id = $req->outlet_id;
            $productData->stock_opname_id = $req->stock_opname_id;
            $productData->product_material_id = $productMaterial->product_material_id;
            $productData->checking_date = $req->checking_date;
            $productData->current_stock = $req->current_stock;
            $productData->checking_stock = $req->checking_stock;
            $productData->difference_stock = $req->difference_stock;
            $productData->sale_price = $productMaterial["unit_price"];
            $productData->description = $req->has('description') ? $req->description : '';
            $productData->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $productData->id,
                'name' => $productData->name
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

        // dd($req);
        // Berhasil
        try {

            // Query Update Data
            $productMaterial = Inventory::where('id', $req->inventory_id)->with('productMaterial')->first();

            $productData = DetailStockOpname::find($id);
            $productData->outlet_id = $productData->outlet_id;
            $productData->stock_opname_id = $productData->stock_opname_id;
            $productData->product_material_id = $productData->product_material_id;
            $productData->checking_date = $productData->checking_date;
            $productData->current_stock = $req->current_stock;
            $productData->checking_stock = $req->checking_stock;
            $productData->difference_stock = $req->difference_stock;
            $productData->sale_price = $productMaterial["unit_price"];
            $productData->description = $req->has('description') ? $req->description : $productData->description;
            $productData->save();
            // dd($productData);


            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $productData->id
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
            $stock = DetailStockOpname::whereId($id)->first();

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
