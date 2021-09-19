<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Workstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class OrderTransactionController extends Controller
{

    // validation
    private function validation(Request $req)
    {
        return $validator = Validator::make($req->all(), [], []);
    }

    // index page datatable
    public function index(Request $req)
    {
        $data = Order::where([
            ['outlet_id', $req->outlet_id],
            ['source_input', 1]
        ]);
        // filter date
        if ($req->startDate && $req->endDate) {
            $data->whereBetween('transaction_date', [$req->startDate, $req->endDate]);
        }
        return DataTables::of($data->orderBy('workstate_id', 'ASC')->orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->editColumn('transaction_date', function ($data) {
                return date('d-m-Y H:i', strtotime($data->transaction_date));
            })
            ->editColumn('total_amount', function ($data) {
                return number_format($data->total_amount, 0, null, '.');
            })
            ->editColumn('tax_amount', function ($data) {
                return number_format($data->tax_amount, 0, null, '.');
            })
            ->make(true);
    }

    // store
    public function store(Request $req)
    {
        // validate form
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // operation
        DB::transaction(function () use ($req) {
            $workstate = Workstate::whereId(1)->first();
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->workstate_id = 1;
            $order->workstate_name = $workstate->name ?? '';
            $order->order_type_id = 1;
            $order->order_type_name = "";
            $order->coupon_id = 1;
            $order->coupon_name = "";
            $order->customer_id = $req->customer_id;
            $order->customer_name = $req->customer_name;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_type_name = $req->customer_type_name;
            $order->code = CashierHelper::generateSaleOrderCode($req);
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->source_input = 1;
            $order->total_amount = $req->total_amount;
            $order->final_amount = $req->final_amount;
            $order->surcharge_amount = $req->surcharge_amount;
            $order->total_discount_amount = $req->total_discount_amount;
            $order->total_promo_amount = $req->total_promo_amount;
            $order->membership_discount_amount = $req->membership_discount_amount;
            $order->tax_amount = $req->tax_amount;
            $order->order_type_description = $req->order_type_description;
            $order->description = $req->description ?? '';
            $order->save();
            // insert order_details
            CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id);
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Data!',
                'id' => $order->id
            ], 200);
        });
    }

    // update
    public function update(Request $req, $id)
    {
        // validate form
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // operation
        DB::transaction(function () use ($req, $id) {
            $workstate = Workstate::whereId(1)->first();
            $order = Order::find($id);
            if (!$order) {
                // data not found response
                return response()->json([
                    'title' => 'not found',
                    'message' => 'data tidak ditemukan',
                    'id' => $id
                ], 204);
            }
            $order->outlet_id = $req->outlet_id;
            $order->workstate_id = 1;
            $order->workstate_name = $workstate->name ?? '';
            $order->customer_id = $req->customer_id;
            $order->customer_name = $req->customer_name;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_type_name = $req->customer_type_name;
            $order->code = CashierHelper::generateSaleOrderCode($req);
            $order->total_amount = $req->total_amount;
            $order->final_amount = $req->final_amount;
            $order->surcharge_amount = $req->surcharge_amount;
            $order->total_discount_amount = $req->total_discount_amount;
            $order->total_promo_amount = $req->total_promo_amount;
            $order->membership_discount_amount = $req->membership_discount_amount;
            $order->tax_amount = $req->tax_amount;
            $order->order_type_description = $req->order_type_description;
            $order->description = $req->description ?? '';
            $order->save();
            // delete old order_details
            OrderDetail::where('order_id', $id)->forceDelete();
            // insert new order_details
            CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id);
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $id
            ], 200);
        });
    }
}
