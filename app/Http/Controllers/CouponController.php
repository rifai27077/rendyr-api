<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{

    // validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_percent' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'amount' => 'required',
            'max_amount' => Rule::requiredIf($req->is_percent == 1)
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'after' => 'Kolom :attriubute harus sesudah tanggal berlaku'
        ], [
            'name' => 'nama',
            'amount' => 'jumlah potongan',
            'is_percent' => 'tipe potongan',
            'start_date' => 'tanggal berlaku',
            'end_date' => 'tanggal kadaluarsa',
            'max_amount' => 'maksimal potongan'
        ]);
    }

    // get datatable
    public function datatable(Request $req)
    {
        $data = Coupon::where([
            ['id', '!=', 1],
            ['outlet_id', $req->outlet_id],
        ])->orderBy('end_date', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('valid_date', function ($data) {
                return date('d-m-Y', strtotime($data->start_date)) . " s/d " . date('d-m-Y', strtotime($data->end_date));
            })
            ->editColumn('display_amount', function ($data) {
                $coupon = ($data->amount * 100) . '%';
                $data->is_percent != 1 ? $coupon = 'Rp ' . number_format($data->amount, 0, null, '.') : false;
                return $coupon;
            })
            ->editColumn('is_expired', function ($data) {
                $endDate = date('Y-m-d', strtotime($data->end_date));
                $now = date('Y-m-d');
                if ($endDate <= $now) {
                    return 1;
                }
                return 0;
            })
            ->orderColumn('name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('name', $order);
            })
            ->orderColumn('display_amount', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('amount', $order);
            })
            ->orderColumn('valid_date', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('end_date', $order);
            })
            ->filter(function ($query) use ($req) {
                if ($req->has('search') && $req->search != '') {
                    $query->where('name', 'like', "%$req->search%");
                }
                if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                    $query->whereDate('start_date', '>=', $req->startDate)
                        ->whereDate('end_date', '<=', $req->endDate);
                }
            }, true)
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = Coupon::where([
            ['outlet_id', $req->outlet_id],
            ['name', 'like', "%$req->search%"]
        ])->orderBy('end_date', 'DESC');
        // get count
        $count = $data->count();
        // paginate
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        $data->transform(function ($item) {
            if (date('Y-m-d', strtotime($item->end_date)) <= date('Y-m-d')) {
                $item->is_expired = 1;
            } else {
                $item->is_expired = 0;
            }
            return $item;
        });
        // with server time
        $serverTime = "";
        if ($req->has('with_server_time') && $req->with_server_time == 'true') {
            $serverTime = date("Y-m-d H:i:s");
        }
        // return json
        return response()->json([
            'total_row' => $count,
            'data' => $data,
            'server_time' => $serverTime
        ]);
    }

    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {
            // Query Data
            $data = Coupon::findOrFail($id);
            $data = Coupon::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->first();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart
    public function getChartCount(Request $req, $outletId)
    {
        try {
            // Query Data
            $coupon = Coupon::where('outlet_id', $outletId)->get();

            $order = Order::selectRaw('count(*) as count_id, coupon_id, coupon_name',)
                ->whereIn('coupon_id', $coupon->pluck('id'))
                ->groupBy('coupon_id')
                ->get();

            $data = ['value' => [], 'data' => $order->pluck('count_id', 'coupon_id'), 'categories' => $coupon->pluck('name'), 'coupon_id' => $coupon->pluck('id')];
            return $data;
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    // Get Chart
    public function getChartPrice(Request $req, $outletId)
    {
        try {
            // Query Data
            $coupon = Coupon::where('outlet_id', $outletId)->get();

            $order = Order::selectRaw('SUM(coupon_amount) as total_amount, coupon_name, coupon_id')
                ->whereIn('coupon_id', $coupon->pluck('id'))
                ->groupBy('coupon_id')
                ->get();

            $data = ['value' => [], 'data' => $order->pluck('total_amount', 'coupon_id'), 'categories' => $coupon->pluck('name'), 'coupon_id' => $coupon->pluck('id')];
            return $data;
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
            $coupon = new Coupon;
            $coupon->outlet_id = $req->outlet_id;
            $coupon->start_date = $req->start_date;
            $coupon->end_date = $req->end_date;
            $coupon->name = $req->name;
            $coupon->is_percent = $req->is_percent;
            if ($req->is_percent == 1) {
                $couponAmount = ($req->amount / 100);
                $coupon->max_amount = str_replace(['.', ','], ['', ''], $req->max_amount);
            } else {
                $couponAmount = str_replace(['.', ','], ['', ''], $req->amount);
            }
            $coupon->amount = $couponAmount;
            $coupon->description = $req->has('description') ? $req->description : '';
            $coupon->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $coupon->id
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
            $coupon = Coupon::findOrFail($id);
            $coupon->outlet_id = $req->outlet_id;
            $coupon->start_date = $req->start_date;
            $coupon->end_date = $req->end_date;
            $coupon->name = $req->name;
            $coupon->is_percent = $req->is_percent;
            if ($req->is_percent == 1) {
                $couponAmount = ($req->amount / 100);
                $coupon->max_amount = str_replace(['.', ','], ['', ''], $req->max_amount);
            } else {
                $couponAmount = str_replace(['.', ','], ['', ''], $req->amount);
            }
            $coupon->amount = $couponAmount;
            $coupon->description = $req->has('description') ? $req->description : '';
            $coupon->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $coupon->id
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
            Coupon::whereId($id)->delete();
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
