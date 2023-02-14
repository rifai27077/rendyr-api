<?php

namespace App\Http\Controllers;

use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CouponController extends Controller
{

    // datatable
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
                if ($endDate <= $now)
                    return 1;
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
        $whereArr = [['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]];
        // filter search
        if ($req->has('search') && $req->search != '') {
            array_push($whereArr, [['name', 'like', "%$req->search%"]]);
        }
        $data = Coupon::where($whereArr)->orderBy('end_date', 'DESC');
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

    // get
    public function get(Request $req, $id)
    {
        // Query Data
        $data = Coupon::where([
            ['id', $id],
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
        ])->first();
        if (!$data)
            return response()->make('', 204);
        // response
        return response()->json($data);
    }

    // chart
    public function getChartCount(Request $req, $outletId)
    {
        $coupon = Coupon::where('outlet_id', $outletId)->get();
        $order = Order::selectRaw('count(*) as count_id, coupon_id, coupon_name')
            ->whereIn('coupon_id', $coupon->pluck('id'))->where('workstate_id', 2)
            ->groupBy('coupon_id')
            ->get();
        $data = ['value' => [], 'data' => $order->pluck('count_id', 'coupon_id'), 'categories' => $coupon->pluck('name'), 'coupon_id' => $coupon->pluck('id')];
        // response
        return $data;
    }

    // chart amount
    public function getChartPrice(Request $req, $outletId)
    {
        $coupon = Coupon::where('outlet_id', $outletId)->get();
        $order = Order::selectRaw('SUM(coupon_amount-referal_discount_amount) as total_amount, coupon_name, coupon_id')
            ->whereIn('coupon_id', $coupon->pluck('id'))->where('workstate_id', 2)
            ->groupBy('coupon_id')
            ->get();
        $data = ['value' => [], 'data' => $order->pluck('total_amount', 'coupon_id'), 'categories' => $coupon->pluck('name'), 'coupon_id' => $coupon->pluck('id')];
        // response
        return $data;
    }

    // store
    public function store(CouponRequest $req)
    {
        $coupon = new Coupon;
        $coupon->outlet_id = $req->outlet_id;
        $coupon->start_date = $req->start_date;
        $coupon->end_date = $req->end_date;
        $coupon->name = $req->name;
        if ($req->has('is_percent') && $req->is_percent == 1) {
            $couponAmount = ($req->amount / 100);
            $coupon->max_amount = str_replace(['.', ','], ['', ''], $req->max_amount);
        } else {
            $couponAmount = str_replace(['.', ','], ['', ''], $req->amount);
        }
        $coupon->is_percent = $req->has('is_percent') ? $req->is_percent : 0;
        $coupon->amount = $couponAmount;
        $coupon->description = $req->has('description') ? $req->description : '';
        $coupon->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $coupon->id
        ]);
    }

    // update
    public function update(CouponRequest $req, $id)
    {
        $coupon = Coupon::find($id);
        if (!$coupon)
            return response()->make('', 204);
        $coupon->outlet_id = $req->outlet_id;
        $coupon->start_date = $req->start_date;
        $coupon->end_date = $req->end_date;
        $coupon->name = $req->name;        
        if ($req->has('is_percent') && $req->is_percent == 1) {
            $couponAmount = ($req->amount / 100);
            $coupon->max_amount = str_replace(['.', ','], ['', ''], $req->max_amount);
        } else {
            $couponAmount = str_replace(['.', ','], ['', ''], $req->amount);
        }
        $coupon->is_percent = $req->has('is_percent') ? $req->is_percent : 0;
        $coupon->amount = $couponAmount;
        $coupon->description = $req->has('description') ? $req->description : '';
        $coupon->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $coupon->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $coupon = Coupon::find($id);
        if (!$coupon)
            return response()->make('', 204);
        $coupon->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }
}
