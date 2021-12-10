<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\CommissionXEmployee;
use App\Models\CommissionXProduct;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CommissionController extends Controller
{

    // form validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'name' => 'required|max:255',
            'amount' => 'required',
            'products' => 'required|array',
            'employees' => 'required|array'
        ], [
            'required' => ':attribute tidak boleh kosong',
            'max' => 'panjang maksimal 255 karakter',
            'array' => 'bentuk data tidak valid'
        ], [
            'name' => 'Nama',
            'amount' => 'Nominal',
            'products' => 'Produk',
            'employees' => 'Pegawai'
        ]);
    }

    // datatable
    public function datatable(Request $req)
    {
        try {
            $data = Commission::where('outlet_id', $req->outlet_id);
            if ($req->startDate && $req->endDate) {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // fetch
    public function fetch(Request $req)
    {
        try {
            $data = Commission::where('outlet_id', $req->outlet_id);
            if ($req->has('paginate') && $req->paginate == "true") {
                $req->page == 1 ? $skip = 0 : $skip = $req->page * $req->limit;
                $data = $data->skip($skip)->take($req->limit)->get();
            } else {
                $data = $data->get();
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get($id)
    {
        try {
            $data = Commission::find($id);
            if (!$data) {
                return response()->json([
                    'title' => 'not found',
                    'message' => 'data tidak ditemukan',
                    'id' => $id
                ], 204);
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get data with its related
    public function getComplete($id)
    {
        try {
            $data = Commission::with('product', 'employee')
                ->find($id);
            $data->product->transform(function(Product $item) {
                $item->category_name = $item->productCategory->name ?? '';
                return collect($item)->forget('product_category');
            });
            $data->employee->transform(function(User $item) {
                $item->role_name = $item->userXRole->role->name ?? '';
                return collect($item)->forget('user_x_role');
            });
            if (!$data) {
                return response()->json([
                    'title' => 'not found',
                    'message' => 'data tidak ditemukan',
                    'id' => $id
                ], 204);
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // store
    public function store(Request $req)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        return DB::transaction(function () use ($req) {
            // insert data
            $data = new Commission();
            $data->outlet_id = $req->has('outlet_id') ? $req->outlet_id : 0;
            $data->name = $req->has('name') ? $req->name : '';
            $data->amount = $req->has('amount') ? str_replace(['.', ','], ['', ''], $req->amount) : 0;
            $data->description = $req->has('description') ? $req->description : '';
            $data->save();
            // insert commission_x_product
            foreach ($req->products as $key => $value) {
                $relation = new CommissionXProduct();
                $relation->outlet_id = $data->outlet_id;
                $relation->commission_id = $data->id;
                $relation->product_id = $value;
                $relation->commission_name = $data->name;
                $relation->commission_amount = $data->amount;
                $relation->save();
            }
            // insert commission_x_employee
            foreach ($req->employees as $key => $value) {
                $relation = new CommissionXEmployee();
                $relation->outlet_id = $data->outlet_id;
                $relation->commission_id = $data->id;
                $relation->employee_id = $value;
                $relation->commission_name = $data->name;
                $relation->commission_amount = $data->amount;
                $relation->save();
            }
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $data->id
            ]);
        });
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        return DB::transaction(function () use ($req, $id) {
            // insert data
            $data = Commission::find($id);
            if (!$data) {
                return response()->json([
                    'title' => 'not found',
                    'message' => 'data tidak ditemukan',
                    'id' => $id
                ], 204);
            }
            $data->outlet_id = $req->has('outlet_id') ? $req->outlet_id : $data->outlet_id;
            $data->name = $req->has('name') ? $req->name : $data->name;
            $data->amount = $req->has('amount') ? str_replace(['.', ','], ['', ''], $req->amount) : $data->amount;
            $data->description = $req->has('description') ? $req->description : '';
            $data->save();
            // delete old commission_x_employee
            $oldXEmployee = CommissionXEmployee::where('commission_id', $data->id)->forceDelete();
            // delete old commission_x_product
            $oldXProduct = CommissionXProduct::where('commission_id', $data->id)->forceDelete();
            // insert commission_x_product
            foreach ($req->products as $key => $value) {
                $relation = new CommissionXProduct();
                $relation->outlet_id = $data->outlet_id;
                $relation->commission_id = $data->id;
                $relation->product_id = $value;
                $relation->commission_name = $data->name;
                $relation->commission_amount = $data->amount;
                $relation->save();
            }
            // insert commission_x_employee
            foreach ($req->employees as $key => $value) {
                $relation = new CommissionXEmployee();
                $relation->outlet_id = $data->outlet_id;
                $relation->commission_id = $data->id;
                $relation->employee_id = $value;
                $relation->commission_name = $data->name;
                $relation->commission_amount = $data->amount;
                $relation->save();
            }
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $data->id
            ]);
        });
    }

    // delete
    public function delete($id)
    {
        try {
            // Delete Data
            DB::transaction(function () use ($id) {
                $data = Commission::find($id);
                if (!$data) {
                    return response()->json([
                        'title' => 'not found',
                        'message' => 'data tidak ditemukan',
                        'id' => $id
                    ], 204);
                }
                // delete commission_x_product
                $xProduct = CommissionXProduct::where('commission_id', $data->id)->first();
                if ($xProduct) {
                    $xProduct->forceDelete();
                }
                // delete commission_x_employee
                $xEmployee = CommissionXEmployee::where('commission_id', $data->id)->first();
                if ($xEmployee) {
                    $xEmployee->forceDelete();
                }
                $data->delete();
                // TODO delete data relation
            });
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
