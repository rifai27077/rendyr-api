<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommissionRequest;
use App\Models\Commission;
use App\Models\CommissionXEmployee;
use App\Models\CommissionXOnlineReseller;
use App\Models\CommissionXProduct;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CommissionController extends Controller
{

    // datatable
    public function datatable(Request $req)
    {
        $data = Commission::where('outlet_id', $req->outlet_id);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
        }
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('type', function ($item) {
                return $item->is_online_reseller == 1 ? 'Komisi Online Reseller' : 'Komisi Pegawai';
            })
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = Commission::where('outlet_id', $req->outlet_id);
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = Commission::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // get data with its related
    public function getComplete($id)
    {
        $data = Commission::with('products', 'employees', 'onlineResellers')
            ->find($id);
        if (!$data)
            return response()->make('', 204);
        $data->products->transform(function (Product $item) {
            $item->category_name = $item->productCategory->name ?? '';
            return collect($item)->forget('product_category');
        });
        $data->employees->transform(function (User $item) {
            $item->role_name = $item->userXRole->role->name ?? '';
            return collect($item)->forget('user_x_role');
        });
        return response()->json($data);
    }

    // store
    public function store(CommissionRequest $req)
    {
        return DB::transaction(function () use ($req) {
            // insert data
            $data = new Commission();
            $data->outlet_id = $req->has('outlet_id') ? $req->outlet_id : 0;
            $data->name = $req->has('name') ? $req->name : '';
            $data->is_percent = $req->has('is_percent') ? $req->is_percent : 0;
            $data->amount = $req->has('amount') ? str_replace(['.', ','], ['', ''], $req->amount) : 0;
            if ($req->has('is_online_reseller') && $req->is_online_reseller == 1)
                $data->is_online_reseller = $req->is_online_reseller;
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
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $data->id
            ]);
        });
    }

    // update
    public function update(CommissionRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            // insert data
            $data = Commission::find($id);
            if (!$data)
                return response()->make('', 204);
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
            // response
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
        DB::transaction(function () use ($id) {
            $data = Commission::find($id);
            if (!$data)
                return response()->make('', 204);
            // delete commission_x_product
            CommissionXProduct::where('commission_id', $data->id)->forceDelete();
            // delete commission_x_employee
            CommissionXEmployee::where('commission_id', $data->id)->forceDelete();
            // delete commission_x_online_reseller
            CommissionXOnlineReseller::where('commission_id', $data->id)->forceDelete();
            $data->delete();
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

}
