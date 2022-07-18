<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Models\OrderReservation;
use App\Models\Workstate;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class OrderReservationController extends Controller
{

    // validation
    public function validation($req)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'customer_id' => 'required|numeric',
            'reservation_date' => 'required|date|after:yesterday',
            'time_begin' => 'required',
            'time_end' => 'required',
            'customer_name' => 'required',
            'phone' => 'required|numeric',
            'email' => 'nullable'
        ];
        if ($req->save_customer == 1) {
            $rules['email'] = 'nullable|email:rfc,dns|unique:customers,email,NULL,id,deleted_at,NULL';
        } else {
            $rules['email'] = 'nullable';
        }
        return Validator::make($req->all(), $rules, [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
            'after' => ':attribute tidak boleh kemarin',
        ], [
            'reservation_date' => 'Tgl reservasi',
            'time_begin' => 'Waktu mulai',
            'time_end' => 'Waktu selesai',
            'customer_name' => 'Nama pelanggan',
            'phone' => 'Telepon'
        ]);
    }

    // datatable
    public function index(Request $req)
    {
        try {
            $data = OrderReservation::where('outlet_id', $req->outlet_id);
            // filter periode
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->where('created_at', '>=', Carbon::parse($req->startDate)->hour(0)->format('Y-m-d H:i:s'))->where('created_at', '<=', Carbon::parse($req->endDate)->hour(23)->format('Y-m-d H:i:s'));
            }
            // filter workstate
            if ($req->has('workstate_id') && $req->workstate_id != '') {
                $data->where('workstate_id', $req->workstate_id);
            }
            // datatable
            return DataTables::eloquent($data->orderBy('reservation_date'))
                ->addIndexColumn()
                ->editColumn('time_begin', function ($data) {
                    return date('H:i', strtotime($data->time_begin));
                })
                ->editColumn('time_end', function ($data) {
                    return date('H:i', strtotime($data->time_end));
                })
                ->addColumn('payment_status', function ($data) {
                    return $data->order->workstate_name;
                })
                ->addColumn('order_items', function ($data) {
                    $arr = [];
                    foreach ($data->order->orderDetails as $index => $value) {
                        array_push($arr, "$value->quantity x $value->product_name");
                    }
                    return $arr;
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
            $data = OrderReservation::where('outlet_id', $req->outlet_id);
            // filter time
            if ($req->has('time_filter_id') && $req->time_filter_id != Constant::$ORDER_CUSTOM_CALENDAR) {
                $timeFilter = $req->time_filter_id;
                if ($timeFilter == Constant::$ORDER_TODAY) {
                    $data->whereDate('reservation_date', date('Y-m-d'));
                } else if ($timeFilter == Constant::$ORDER_YESTERDAY) {
                    $data->whereDate('reservation_date', date('Y-m-d', strtotime('-1 days')));
                } else if ($timeFilter == Constant::$ORDER_THIS_WEEK) {
                    $data->whereDate('reservation_date', '>=', date('Y-m-d', strtotime('-7 days')))
                        ->whereDate('reservation_date', '<=', date('Y-m-d'));
                } else if ($timeFilter == Constant::$ORDER_THIS_MONTH) {
                    $data->whereDate('reservation_date', '>=', Carbon::now()->firstOfMonth()->format('Y-m-d'))
                        ->whereDate('reservation_date', '<=', date('Y-m-d'));
                }
            }
            // filter custom date
            if ($req->has('startDate') && $req->startDate != '') {
                $data->whereDate('reservation_date', '>=', $req->startDate);
            }
            if ($req->has('endDate') && $req->endDate != '') {
                $data->whereDate('reservation_date', '<=', $req->endDate);
            }
            // filter workstate
            if ($req->has('workstate_id') && $req->workstate_id != '') {
                $data->where('workstate_id', $req->workstate_id);
            }
            // filter customer name
            if ($req->has('search_customer') && $req->search_customer != '') {
                $data = $data->where("customer_name", "LIKE", "%$req->search_customer%");
            }
            // get count
            $count = $data->count();
            // paginate
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->orderBy('reservation_date')
                ->skip($skip)
                ->take($req->limit)
                ->get();
            $data->transform(function ($item) {
                $orderItems = [];
                foreach ($item->order->orderDetails as $value) {
                    array_push($orderItems, "$value->quantity x $value->product_name");
                }
                $item['order_items'] = $orderItems;
                return collect($item)->forget('order')->forget('orderDetails');
            });
            // response
            return response()->json([
                'total_row' => $count,
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // store
    public function store(Request $req)
    {
        // validate
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $workstate = Workstate::whereId(9)->first();
            $reservation = DB::transaction(function () use ($req, $workstate) {
                // insert reservation data
                $reservation = new OrderReservation;
                $reservation->outlet_id = $req->outlet_id;
                $reservation->workstate_id = $workstate->id;
                $reservation->workstate_name = $workstate->name;
                $reservation->reservation_date = $req->reservation_date;
                $reservation->reservation_end_date = $req->reservation_end_date;
                $reservation->time_begin = $req->time_begin;
                $reservation->time_end = $req->time_end;
                $reservation->customer_name = $req->customer_name;
                $reservation->phone = $req->phone;
                $reservation->email = $req->email;
                $reservation->description = $req->description;
                $reservation->save();
                // save customer
                if ($req->save_customer == 1) {
                    $customer = new Customer;
                    $customer->outlet_id = $req->outlet_id;
                    $customer->name = $req->customer_name;
                    $customer->email = $req->email;
                    $customer->phone = $req->phone;
                    $customer->save();
                }
                return $reservation;
            });
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $reservation->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // change status
    public function changeStatus(Request $req)
    {
        try {
            $workstate = Workstate::whereId($req->workstate_id)->first();
            $reservation = OrderReservation::whereId($req->id)->first();
            $reservation->workstate_id = $workstate->id;
            $reservation->workstate_name = $workstate->name;
            $reservation->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Status!',
                'id' => $reservation->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
