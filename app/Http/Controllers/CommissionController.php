<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\CommissionXEmployee;
use App\Models\CommissionXOnlineReseller;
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
        $rules = [
            'name' => 'required|max:255',
            'amount' => 'required',
            'is_percent' => 'required',
            'products' => 'required|array',
            'employees' => 'nullable|array',
            'online_resellers' => 'nullable|array'
        ];
        if ($req->has('is_online_reseller') && $req->is_online_reseller == 1) {
            $rules['online_resellers'] = 'required|array';
        } else {
            $rules['employees'] = 'required|array';
        }
        return Validator::make($req->all(), $rules, [
            'required' => ':attribute tidak boleh kosong',
            'max' => 'panjang maksimal 255 karakter',
            'array' => 'bentuk data tidak valid'
        ], [
            'name' => 'Nama',
            'amount' => 'Nominal',
            'is_percent' => 'Tipe Nominal',
            'products' => 'Produk',
            'employees' => 'Pegawai',
            'online_resellers' => 'Online Reseller'
        ]);
    }

    // datatable
    public function datatable(Request $req)
    {
        try {
            $data = Commission::where('outlet_id', $req->outlet_id);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('type', function ($item) {
                    return $item->is_online_reseller == 1 ? 'Komisi Online Reseller' : 'Komisi Pegawai';
                })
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
                $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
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
            $data = Commission::with('products', 'employees', 'onlineResellers')
                ->find($id);
            $data->products->transform(function (Product $item) {
                $item->category_name = $item->productCategory->name ?? '';
                return collect($item)->forget('product_category');
            });
            $data->employees->transform(function (User $item) {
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
            $data->is_percent = $req->has('is_percent') ? $req->is_percent : 0;
            $data->amount = $req->has('amount') ? str_replace(['.', ','], ['', ''], $req->amount) : 0;
            if ($req->has('is_online_reseller') && $req->is_online_reseller == 1) {
                $data->is_online_reseller = $req->is_online_reseller;
            }
            $data->description = $req->has('description') ? $req->description : '';
            $data->save();
            // insert commission_x_product
            foreach ($req->products as $key => $value) {
                $relation = new CommissionXProduct();
                $relation->outlet_id = $data->outlet_id;
                $relation->is_percent = $data->is_percent;
                $relation->commission_id = $data->id;
                $relation->product_id = $value;
                $relation->commission_name = $data->name;
                $relation->commission_amount = $data->amount;
                $relation->save();
            }
            if ($data->is_online_reseller == 0) {
                if ($req->has('employees') && $req->employees != '') {
                    // insert commission_x_employee
                    foreach ($req->employees as $key => $value) {
                        $relation = new CommissionXEmployee();
                        $relation->outlet_id = $data->outlet_id;
                        $relation->is_percent = $data->is_percent;
                        $relation->commission_id = $data->id;
                        $relation->employee_id = $value;
                        $relation->commission_name = $data->name;
                        $relation->commission_amount = $data->amount;
                        $relation->save();
                    }
                }
            } else {
                // insert commission_x_online_reseller
                if ($req->has('online_resellers') && $req->online_resellers != '') {
                    foreach ($req->online_resellers as $key => $value) {
                        $relation = new CommissionXOnlineReseller();
                        $relation->outlet_id = $data->outlet_id;
                        $relation->is_percent = $data->is_percent;
                        $relation->commission_id = $data->id;
                        $relation->online_reseller_id = $value;
                        $relation->commission_name = $data->name;
                        $relation->commission_amount = $data->amount;
                        $relation->save();
                    }
                }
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
            $data->is_percent = $req->has('is_percent') ? $req->is_percent : $data->is_percent;
            $data->amount = $req->has('amount') ? str_replace(['.', ','], ['', ''], $req->amount) : $data->amount;
            $data->description = $req->has('description') ? $req->description : '';
            $data->save();
            // delete old commission_x_employee
            CommissionXEmployee::where('commission_id', $data->id)->forceDelete();
            // delete old commission_x_product
            CommissionXProduct::where('commission_id', $data->id)->forceDelete();
            // delete old commission_x_online_reseller
            CommissionXOnlineReseller::where('commission_id', $data->id)->forceDelete();
            // insert commission_x_product
            foreach ($req->products as $key => $value) {
                $relation = new CommissionXProduct();
                $relation->outlet_id = $data->outlet_id;
                $relation->is_percent = $data->is_percent;
                $relation->commission_id = $data->id;
                $relation->product_id = $value;
                $relation->commission_name = $data->name;
                $relation->commission_amount = $data->amount;
                $relation->save();
            }
            if ($data->is_online_reseller == 0) {
                // insert commission_x_employee
                foreach ($req->employees as $key => $value) {
                    $relation = new CommissionXEmployee();
                    $relation->outlet_id = $data->outlet_id;
                    $relation->is_percent = $data->is_percent;
                    $relation->commission_id = $data->id;
                    $relation->employee_id = $value;
                    $relation->commission_name = $data->name;
                    $relation->commission_amount = $data->amount;
                    $relation->save();
                }
            } else {
                // insert commission_x_online_reseller
                foreach ($req->online_resellers as $key => $value) {
                    $relation = new CommissionXOnlineReseller();
                    $relation->outlet_id = $data->outlet_id;
                    $relation->is_percent = $data->is_percent;
                    $relation->commission_id = $data->id;
                    $relation->online_reseller_id = $value;
                    $relation->commission_name = $data->name;
                    $relation->commission_amount = $data->amount;
                    $relation->save();
                }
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
                CommissionXProduct::where('commission_id', $data->id)->forceDelete();
                // delete commission_x_employee
                CommissionXEmployee::where('commission_id', $data->id)->forceDelete();
                // delete commission_x_online_reseller
                CommissionXOnlineReseller::where('commission_id', $data->id)->forceDelete();
                $data->delete();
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
