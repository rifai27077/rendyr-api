<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Coupon;
use App\Models\OrderDetail;
use App\Models\PaymentMethod;
use App\Models\Workstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Helpers\CashierHelper;
use App\Helpers\Constant;
use App\Models\EmployeeCommission;
use App\Models\Membership;
use App\Models\ReferalCode;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{

    // validation
    public function validation($req, $isCheckout = true)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'customer_id' => 'required|numeric|exists:App\Models\Customer,id',
            'product_id.*' => 'required|numeric|exists:App\Models\Product,id',
            'quantity.*' => 'required|numeric'
        ];
        if ($isCheckout) {
            if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER) {
                $rules['bank_account'] = 'required|exists:\App\Models\PaymentMethod,id';
            } else if ($req->payment_method_id == Constant::$PAYMENT_EDC) {
                $rules['bank_id'] = 'required|exists:\App\Models\Bank,id';
                $rules['struct_edc'] = 'required';
                $rules['card_type'] = 'required';
                $rules['card_number'] = 'required|numeric';
            } else if ($req->payment_method_id == Constant::$PAYMENT_EWALLET) {
                $rules['e_wallet_id'] = 'required';
            } else if ($req->payment_method_id == Constant::$PAYMENT_OTHER) {
                $rules['other_payment_method'] = 'required';
            }
        }
        return Validator::make($req->all(), $rules, [
            'required' => ':attribute harus diisi',
            'exists' => ':attribute tidak valid',
            'numeric' => ':attribute harus berupa angka',
        ], [
            'customer_id' => 'Pelanggan',
            'product_id' => 'Produk',
            'bank_id' => 'Bank',
            'bank_account' => 'Rekening bank',
            'e_wallet_id' => 'E-wallet',
            'struct_edc' => 'No struk',
            'card_type' => 'Jenis kartu',
            'card_number' => 'No kartu',
            'other_payment_method' => 'Metode pembayaran'
        ]);
    }

    // use coupon
    public function useCoupon(Request $req)
    {
        // validasi data
        $validator = Validator::make($req->all(), [
            'id' => 'required',
            'total' => 'required'
        ], ['required' => 'Harap input kode kupon']);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // find coupon
        $coupon = Coupon::find($req->id);
        if (!$coupon) {
            return response()->json([
                'code' => 'Kupon Tidak Terdaftar',
            ], 422);
        }
        // is coupon started
        $now = date('Y-m-d H:i:s');
        if ($coupon->start_date >= $now) {
            return response()->json([
                'code' => 'Kupon Belum Berlaku',
            ], 422);
        }
        // is coupon expired
        if ($coupon->end_date <= $now) {
            return response()->json([
                'code' => 'Kupon Kadaluarsa',
            ], 422);
        }
        // coupon amount exceeded total payment
        if ($coupon->is_percent == 0 && $coupon->amount > $req->total) {
            return response()->json([
                'code' => 'Total Belanja Minimal Rp ' . number_format($coupon->amount, 0, '.', '.'),
            ], 422);
        }
        // return json
        return response()->json([
            "title" => "success",
            "message" => "Kupon Digunakan",
            "id" => $coupon->id,
            "is_percent" => $coupon->is_percent,
            "name" => $coupon->name,
            "amount" => $coupon->amount,
            "max_amount" => $coupon->max_amount
        ]);
    }

    // use referal code
    public function useReferalCode(Request $req)
    {
        // validation
        $validator = Validator::make($req->all(), [
            'code' => 'required',
            'total' => 'required'
        ], [
            'required' => 'Harap input kode referal'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            // check referal code
            $referalCode = ReferalCode::where([
                ['referal_code', $req->code],
                ['outlet_id', $req->outlet_id]
            ])->first();
            if (!$referalCode) {
                return response()->json([
                    'code' => 'Kode Tidak Terdaftar',
                ], 422);
            }
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Kode Referal Digunakan',
                'id' => $referalCode->id,
                'is_percent' => 1,
                'name' => $referalCode->referal_code,
                'amount' => $referalCode->customer_discount / 100,
                'max_amount' => 0
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // checkout
    public function checkout(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $checkoutUuid = $req->has('checkoutUuid') ? $req->checkoutUuid : null;

        if ($checkoutUuid) {
            $existingOrder = Order::where('checkout_uuid', $checkoutUuid)
                ->where('workstate_id', Constant::$ORDER_PAID)
                ->first();

            if ($existingOrder) {
                $existingOrder->load([
                    'orderDetails',
                    'payment',
                    'customer'
                ]);

                $phone = $existingOrder->customer->phone ?? '-';
                if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
                $existingOrder->customer_phone = $phone;
                if ($existingOrder->payment) {
                    $existingOrder->payment->payment_code = $existingOrder->code;
                }

                return response()->json([
                    'title' => 'success',
                    'message' => 'Transaksi Berhasil',
                    'order' => $existingOrder
                ]);
            }
        }

        return DB::transaction(function () use ($req) {
            $coupon = Coupon::whereId($req->coupon_id)->first();
            if ($req->payment_method_id == Constant::$PAYMENT_OTHER)
                $paymentMethod = PaymentMethod::whereId($req->other_payment_method)->first();
            else if ($req->payment_method_id == Constant::$PAYMENT_EWALLET)
                $paymentMethod = PaymentMethod::whereId($req->e_wallet_id)->first();
            else if ($req->payment_method_id == Constant::$PAYMENT_EDC)
                $paymentMethod = PaymentMethod::whereId(Constant::$PAYMENT_EDC)->first();
            else if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER)
                $paymentMethod = PaymentMethod::whereId($req->bank_account)->first();
            else
                $paymentMethod = PaymentMethod::whereId($req->payment_method_id)->first();
            $workstate = Workstate::whereId(Constant::$ORDER_PAID)->first();
            if ($req->order_type_id == 0) $req->merge(['order_type_id' => 1]);
            // store order
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->has('customer_type_id') ? $req->customer_type_id : null;
            $order->membership_type_id = $req->has('membership_type_id') ? $req->membership_type_id : null;
            $order->customer_id = $req->customer_id;
            $order->user_id = $req->has('user_id') ? $req->user_id : 0;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->order_type_id = $req->order_type_id;
            $order->code = CashierHelper::generateCode($req);
            if ($req->has('order_number') && $req->order_number != null && $req->order_number != 'null' && $req->order_number != '')
                $order->number = $req->order_number;
            if ($req->has('custom_date') && $req->custom_date != '') {
                $time = date('H:i:s');
                $order->transaction_date = date("Y-m-d H:i:s", strtotime($req->custom_date . " " . $time));
            } else
                $order->transaction_date = date("Y-m-d H:i:s");
            if ($req->has('due_date') && $req->due_date != '')
                $order->due_date = $req->due_date;
            if ($req->has('is_customer_member'))
                $order->is_customer_member = $req->is_customer_member;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->user_name = $req->user_name;
            $order->coupon_name = $coupon->name;
            $order->total_amount = $req->total;
            $order->final_amount = $req->final_total_after_tax;
            if ($req->is_quote == 0)
                $order->final_amount_after_quote = $order->final_amount;
            else
                $order->final_amount_after_quote = $req->has('quoted_final_total_after_tax') ? $req->quoted_final_total_after_tax : $req->final_total_after_tax;
            $order->is_quote = $req->has('is_quote') ? $req->is_quote : 0;
            $order->total_promo_amount = $req->total_promo_amount;
            $order->membership_discount_amount = $req->membership_discount;
            $order->tax_amount = $req->has('tax_amount') ? $req->tax_amount : 0;
            $order->tax_percentage = $req->tax_percentage;
            $order->coupon_amount = $req->coupon_amount;
            $order->referal_discount_amount = $req->referal_code_discount;
            $order->workstate_name = $workstate->name;
            $order->order_type_name = $req->order_type_name;
            $order->order_type_description = $req->has('order_type_description') ? $req->order_type_description : "";
            $order->description = $req->notes;
            if ($req->order_type_id == '3')
                $order->customer_address = json_decode($req->order_delivery, true)['customer_address'];
            if ($req->order_type_id == '4' && $req->has('ojek_id'))
                // store ojek
                $order->ojek_id = $req->ojek_id;

            $order->checkout_uuid = $req->has('checkoutUuid') ? $req->checkoutUuid : null;
            $order->save();
            // store referal code
            if ($req->has('referal_code') && $req->has('referal_code_discount')) {
                // if ($req->referal_code != '' && $req->referal_code_discount != 0) {
                //     CashierHelper::storeReferalCodeHistory($order, $req);
                // }
                if ($req->referal_code != '') {
                    CashierHelper::storeReferalCodeHistory($order, $req);
                }
            }
            // check membership
            $pointReward = false;
            if (Membership::select('id', 'customer_id')->where('customer_id', $req->customer_id)->first() != null)
                $pointReward = true;
            // store payments
            CashierHelper::storePayment($req, $order, $coupon, $paymentMethod);
            if ($req->order_type_id == '1' && $req->has('order_table')) {
                // store order tables
                CashierHelper::storeOrderTable($req->order_table, $order->id, $order->outlet_id, 'checkout');
            } else if ($req->order_type_id == '3') {
                // store order deliveries                
                CashierHelper::storeOrderDelivery($req, $req->order_delivery, $order->id);
            } else if ($req->order_type_id == '5') {
                // store order services
                CashierHelper::storeOrderService($req, $req->order_service, $order->id);
            } else if ($req->order_type_id == '6') {
                // store order reservations
                CashierHelper::storeOrderReservation($req, $req->order_reservation, $order->id);
            } else if ($req->order_type_id == '7') {
                // store order pickups
                CashierHelper::storeOrderPickup($req, $req->order_pickup, $order->id);
            }
            // store order details
            CashierHelper::storeOrderDetails($req, $order, 'checkout', $pointReward, $order->customer_id, '', $coupon);
            // $order->payment;
            // $order->orderDetails;
            $order->load([
                'payment',
                'customer',
                'orderDetails.orderDetailXProductVariance.productVariance.variantCategory'
            ]);
            $phone = $order->customer->phone ?? '-';
            if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
            $order->customer_phone = $phone;
            if ($order->payment) {
                $order->payment->payment_code = $order->code;
            }

            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Transaksi Berhasil',
                'order' => $order
            ]);
        });
    }

    // checkout saved order
    public function checkoutSavedOrder(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);

        $checkoutUuid = $req->has('checkoutUuid') ? $req->checkoutUuid : null;
        if ($checkoutUuid) {
            $existingOrder = Order::where('checkout_uuid', $checkoutUuid)
                ->where('workstate_id', Constant::$ORDER_PAID)
                ->first();

            if ($existingOrder) {
                $existingOrder->load([
                    'orderDetails',
                    'payment',
                    'customer'
                ]);

                $phone = $existingOrder->customer->phone ?? '-';
                if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
                $existingOrder->customer_phone = $phone;
                if ($existingOrder->payment) {
                    $existingOrder->payment->payment_code = $existingOrder->code;
                }

                return response()->json([
                    'title' => 'success',
                    'message' => 'Transaksi Berhasil',
                    'order' => $existingOrder
                ]);
            }
        }

        return DB::transaction(function () use ($req) {
            $coupon = Coupon::whereId($req->coupon_id)->first();
            if ($req->payment_method_id == Constant::$PAYMENT_OTHER)
                $paymentMethod = PaymentMethod::whereId($req->other_payment_method)->first();
            else if ($req->payment_method_id == Constant::$PAYMENT_EWALLET)
                $paymentMethod = PaymentMethod::whereId($req->e_wallet_id)->first();
            else if ($req->payment_method_id == Constant::$PAYMENT_EDC)
                $paymentMethod = PaymentMethod::whereId(Constant::$PAYMENT_EDC)->first();
            else if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER)
                $paymentMethod = PaymentMethod::whereId($req->bank_account)->first();
            else
                $paymentMethod = PaymentMethod::whereId($req->payment_method_id)->first();
            $workstate = Workstate::whereId(Constant::$ORDER_PAID)->first();
            // store order
            $order = Order::findOrFail($req->order_id);
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->has('customer_type_id') ? $req->customer_type_id : null;
            $order->membership_type_id = $req->has('membership_type_id') ? $req->membership_type_id : null;
            if ($req->has('order_number') &&  $req->order_number != null && $req->order_number != 'null' && $req->order_number != '')
                $order->number = $req->order_number;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->order_type_id = $req->order_type_id;
            if ($req->has('custom_date') && $req->custom_date != '') {
                $time = date('H:i:s');
                $order->transaction_date = date("Y-m-d H:i:s", strtotime($req->custom_date . " " . $time));
            } else
                $order->transaction_date = date("Y-m-d H:i:s");
            if ($req->has('due_date') && $req->due_date != '')
                $order->due_date = $req->due_date;
            if ($req->has('is_customer_member'))
                $order->is_customer_member = $req->is_customer_member;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $req->coupon_name;
            $order->coupon_amount = $req->coupon_amount;
            $order->referal_discount_amount = $req->referal_code_discount;
            $order->total_amount = $req->total;
            $order->final_amount = $req->final_total_after_tax;
            if ($req->is_quote == 0)
                $order->final_amount_after_quote = $order->final_amount;
            else
                $order->final_amount_after_quote = $req->has('quoted_final_total_after_tax') ? $req->quoted_final_total_after_tax : $req->final_total_after_tax;
            $order->is_quote = $req->is_quote;
            $order->total_promo_amount = $req->total_promo_amount;
            $order->membership_discount_amount = $req->membership_discount;
            $order->tax_amount = $req->has('tax_amount') ? $req->tax_amount : 0;
            $order->tax_percentage = $req->tax_percentage;
            $order->workstate_name = $workstate->name;
            $order->order_type_name = $req->order_type_name;
            $order->order_type_description = $req->has('order_type_description') ? $req->order_type_description : "";
            $order->description = $req->notes;
            if ($req->order_type_id == '4' && $req->has('ojek_id'))
                // store ojek
                $order->ojek_id = $req->ojek_id;

            $order->checkout_uuid = $req->has('checkoutUuid') ? $req->checkoutUuid : null;
            $order->save();
            // store referal code
            if ($req->has('referal_code') && $req->has('referal_code_discount')) {
                if ($req->referal_code != '' && $req->referal_code_discount != 0) {
                    CashierHelper::storeReferalCodeHistory($order, $req);
                }
            }
            // check membership
            $pointReward = false;
            if (Membership::where('customer_id', $req->customer_id)->first() != null) {
                $pointReward = true;
            }
            // store payments            
            CashierHelper::storePayment($req, $order, $coupon, $paymentMethod);
            if ($req->order_type_id == '1' && $req->has('order_table')) {
                // store order tables
                CashierHelper::storeOrderTable($req->order_table, $order->id, $order->outlet_id, 'checkoutSavedOrder');
            } else if ($req->order_type_id == '3') {
                // store order deliveries                
                CashierHelper::storeOrderDelivery($req, $req->order_delivery, $order->id);
            } else if ($req->order_type_id == '5') {
                // store order services
                CashierHelper::storeOrderService($req, $req->order_service, $order->id);
            } else if ($req->order_type_id == '6') {
                // store order reservations
                CashierHelper::storeOrderReservation($req, $req->order_reservation, $order->id);
            } else if ($req->order_type_id == '7') {
                // store order pickups
                CashierHelper::storeOrderPickup($req, $req->order_pickup, $order->id);
            }
            // delete employee commissions            
            EmployeeCommission::whereIn('order_detail_id', $order->orderDetailsId)->forceDelete();
            // delete old order details            
            OrderDetail::where('order_id', $req->order_id)->forceDelete();
            // store order details            
            CashierHelper::storeOrderDetails($req, $order, 'checkout', $pointReward, $order->customer_id, '', $coupon);

            $order->payment;
            $order->orderDetails;
            $phone = $order->customer->phone ?? '-';
            if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
            $order->customer_phone = $phone;


            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Transaksi Berhasil',
                'order' => $order
            ]);
        });
    }

    // store
    public function store(Request $req)
    {
        $validator = $this->validation($req, false);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        return DB::transaction(function () use ($req) {
            $coupon = Coupon::whereId($req->coupon_id)->first();
            $workstate = Workstate::whereId(1)->first();
            if ($req->order_type_id == 0) $req->merge(['order_type_id' => 1]);
            // store orders
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->has('customer_type_id') ? $req->customer_type_id : null;
            $order->membership_type_id = $req->has('membership_type_id') ? $req->membership_type_id : null;
            $order->customer_id = $req->customer_id;
            $order->user_id = $req->user_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->order_type_id = $req->order_type_id;
            $order->code = CashierHelper::generateCode($req);
            if ($req->has('order_number') &&  $req->order_number != null && $req->order_number != 'null' && $req->order_number != '')
                $order->number = $req->order_number;
            $order->transaction_date = date("Y-m-d H:i:s");
            if ($req->has('due_date') && $req->due_date != '')
                $order->due_date = $req->due_date;
            if ($req->has('is_customer_member'))
                $order->is_customer_member = $req->is_customer_member;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->user_name = $req->user_name;
            $order->coupon_name = $req->coupon_name;
            $order->total_amount = $req->total;
            $order->final_amount = $req->tax_amount == 0 ? $order->total_amount : $req->final_total_after_tax;
            if ($req->is_quote == 0)
                $order->final_amount_after_quote = $order->final_amount;
            else
                $order->final_amount_after_quote = $req->has('quoted_final_total_after_tax') ? $req->quoted_final_total_after_tax : $req->final_total_after_tax;
            $order->is_quote = $req->has('is_quote') ? $req->is_quote : 0;
            $order->total_promo_amount = $req->total_promo_amount;
            $order->membership_discount_amount = $req->membership_discount;
            $order->tax_amount = $req->has('tax_amount') ? $req->tax_amount : 0;
            $order->tax_percentage = $req->tax_percentage;
            $order->coupon_amount = $req->coupon_amount;
            $order->referal_discount_amount = $req->referal_code_discount;
            $order->workstate_name = $workstate->name;
            $order->order_type_name = $req->order_type_name;
            $order->order_type_description = $req->has('order_type_description') ? $req->order_type_description : "";
            $order->description = '';
            if ($req->order_type_id == '3')
                $order->customer_address = json_decode($req->order_delivery, true)['customer_address'];
            if ($req->order_type_id == '4' && $req->has('ojek_id'))
                // store ojek
                $order->ojek_id = $req->ojek_id;
            $order->save();
            if ($req->order_type_id == '1' && $req->has('order_table')) {
                // store order tables
                CashierHelper::storeOrderTable($req->order_table, $order->id, $order->outlet_id, 'save');
            } else if ($req->order_type_id == '3') {
                // store order deliveries                
                CashierHelper::storeOrderDelivery($req, $req->order_delivery, $order->id);
            } else if ($req->order_type_id == '5') {
                // store order services
                CashierHelper::storeOrderService($req, $req->order_service, $order->id);
            } else if ($req->order_type_id == '6') {
                // store order reservations
                CashierHelper::storeOrderReservation($req, $req->order_reservation, $order->id);
            } else if ($req->order_type_id == '7') {
                // store order pickups
                CashierHelper::storeOrderPickup($req, $req->order_pickup, $order->id);
            }
            // store order details
            CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id, '', $coupon);
            $order->payment;
            $order->orderDetails;
            $phone = $order->customer->phone ?? '-';
            if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
            $order->customer_phone = $phone;
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Data Order!',
                'room_types' => CashierHelper::getItemsPrintDestination($req['request']),
                'order' => $order
            ]);
        });
    }

    // update
    public function update(Request $req)
    {
        $validator = $this->validation($req, false);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        return DB::transaction(function () use ($req) {
            $coupon = Coupon::whereId(1)->first();
            $workstate = Workstate::whereId(1)->first();
            if ($req->order_type_id == 0) $req->merge(['order_type_id' => 1]);
            // store orders
            $order = Order::findOrFail($req->order_id);
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->has('customer_type_id') ? $req->customer_type_id : null;
            $order->membership_type_id = $req->has('membership_type_id') ? $req->membership_type_id : null;
            if ($req->has('order_number') && $req->order_number != '')
                $order->number = $req->order_number;
            $order->customer_id = $req->customer_id;
            $order->user_id = $req->user_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->order_type_id = $req->order_type_id;
            $order->transaction_date = date("Y-m-d H:i:s");
            if ($req->has('due_date') && $req->due_date != '')
                $order->due_date = $req->due_date;
            if ($req->has('is_customer_member'))
                $order->is_customer_member = $req->is_customer_member;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->user_name = $req->user_name;
            $order->coupon_name = $req->coupon_name;
            $order->total_amount = $req->total;
            $order->final_amount = $order->final_amount = $req->tax_amount == 0 ? $order->total_amount : $req->final_total_after_tax;
            if ($req->is_quote == 0)
                $order->final_amount_after_quote = $order->final_amount;
            else
                $order->final_amount_after_quote = $req->has('quoted_final_total_after_tax') ? $req->quoted_final_total_after_tax : $req->final_total_after_tax;
            $order->is_quote = $req->has('is_quote') ? $req->is_quote : 0;
            $order->total_promo_amount = $req->total_promo_amount;
            $order->membership_discount_amount = $req->membership_discount;
            $order->tax_amount = $req->has('tax_amount') ? $req->tax_amount : 0;
            $order->tax_percentage = $req->tax_percentage;
            $order->coupon_amount = $req->coupon_amount;
            $order->referal_discount_amount = $req->referal_code_discount;
            $order->workstate_name = $workstate->name;
            $order->order_type_name = $req->order_type_name;
            $order->order_type_description = $req->has('order_type_description') ? $req->order_type_description : "";
            $order->description = '';
            if ($req->order_type_id == '3')
                $order->customer_address = json_decode($req->order_delivery, true)['customer_address'];
            if ($req->order_type_id == '4' && $req->has('ojek_id'))
                // store ojek
                $order->ojek_id = $req->ojek_id;
            $order->save();
            if ($req->order_type_id == '1' && $req->has('order_table')) {
                // store order tables
                CashierHelper::storeOrderTable($req->order_table, $order->id, $order->outlet_id, 'update');
            } else if ($req->order_type_id == '3') {
                // store order deliveries
                CashierHelper::storeOrderDelivery($req, $req->order_delivery, $order->id, 'update');
            } else if ($req->order_type_id == '5') {
                // store order services
                CashierHelper::storeOrderService($req, $req->order_service, $order->id, 'update');
            } else if ($req->order_type_id == '6') {
                // store order reservations
                CashierHelper::storeOrderReservation($req, $req->order_reservation, $order->id, 'update');
            } else if ($req->order_type_id == '7') {
                // store order pickups
                CashierHelper::storeOrderPickup($req, $req->order_pickup, $order->id, true);
            }
            // delete employee commissions
            EmployeeCommission::whereIn('order_detail_id', $order->orderDetailsId)->forceDelete();
            // delete old order details
            OrderDetail::where('order_id', $req->order_id)->forceDelete();
            // store order details                                                
            CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id, '', $coupon);
            $order->payment;
            $order->orderDetails;
            $phone = $order->customer->phone ?? '-';
            if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
            $order->customer_phone = $phone;
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Data!',
                'room_types' => CashierHelper::getItemsPrintDestination($req['request']),
                'order' => $order,
            ]);
        });
    }
}
