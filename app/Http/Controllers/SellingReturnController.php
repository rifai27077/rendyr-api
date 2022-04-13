<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\ParentSellingReturn;
use App\Models\ReturnStock;
use App\Models\SellingReturn;
use Illuminate\Http\Request;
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
        ];

        return Validator::make($req->all(), $this->rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'numeric' => 'Kolom :attibute harus berupa angka',
            'min' => 'Kolom :attribute minimal 3 digit',
        ], [
            'returnDate' => 'Tanggal Retur',
            'reason' => 'Sebab Retur',
            'solution' => 'Klaim Retur',
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {

            // Query Data
            $data = SellingReturn::all();
            return DataTables::of($data)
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
                ->editColumn('no_invoice', function ($data) {
                    return $data->payment->payment_code ?? "";
                })
                ->editColumn('product_name', function ($data) {
                    $product = $data->product->name ?? "";
                    return $product;
                })
                ->editColumn('quantity', function ($data) {
                    $quantity = $data->quantity ?? "";
                    $uom = $data->product->uom_name ?? "";
                    return $quantity . " " . $uom;
                })
                ->editColumn('return_reason_type', function ($data) {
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
            $data = SellingReturn::whereId($id)->first();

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
            $parent = new ParentSellingReturn();
            $parent->return_date = $req->returnDate;
            $parent->save();

            $data_item = json_decode($req->item_return);
            foreach ($data_item as $key => $val) {
                $sellingReturn = new SellingReturn();
                $sellingReturn->parent_selling_id = $parent->id;
                $sellingReturn->outlet_id = $req->outlet_id;
                $sellingReturn->payment_id = $req->payment_id;
                $sellingReturn->payment_detail_id = $val->payment_detail_id;
                $sellingReturn->product_id = $val->product_id;
                $sellingReturn->quantity = $val->quantity;
                $sellingReturn->return_date = $req->returnDate;
                $sellingReturn->return_reason_type = $req->reason;
                $sellingReturn->return_solution_type = $req->solution;
                $sellingReturn->notes = $req->notes ?? "";
                $sellingReturn->save();

                // insert to stock return
                $stockReturn = new ReturnStock();
                $stockReturn->selling_return_id = $sellingReturn->id;
                $stockReturn->quantity = $val->quantity;
                $stockReturn->is_return_to_stock = 0;
                $stockReturn->save();
            }


            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $parent->id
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

            // Query Update Data
            $sellingReturn = SellingReturn::whereId($id)->first();
            $sellingReturn->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $sellingReturn->id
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
            SellingReturn::whereId($id)->delete();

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
