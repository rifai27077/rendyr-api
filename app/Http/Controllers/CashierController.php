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
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'code' => 'required',
            'total' => 'required'
        ], [
            'required' => 'Harap input kode kupon'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            // Check Coupon Name
            $coupon = Coupon::where([
                ['name', $req->code],
                ['outlet_id', $req->outlet_id]
            ]);
            if (empty($coupon->first())) {
                return response()->json([
                    'code' => 'Kupon Tidak Terdaftar',
                ], 422);
            }
            if ($coupon->first()->is_percent == '0' && $coupon->first()->amount >= $req->total) {
                return response()->json([
                    'code' => 'Total Belanja Minimal Rp ' . number_format($coupon->first()->amount, 0, '.', '.'),
                ], 422);
            }
            // Check Coupon Expired
            $coupon->whereDate('start_date', '<=', date('Y-m-d H:i:s'))->whereDate('end_date', '>=', date('Y-m-d H:i:s'));
            if (empty($coupon->first())) {
                return response()->json([
                    'code' => 'Kupon Kadaluarsa',
                ], 422);
            }
            // Return Success Message
            return response()->json([
                "title" => "success",
                "message" => "Kupon Digunakan",
                "id" => $coupon->first()->id,
                "is_percent" => $coupon->first()->is_percent,
                "name" => $coupon->first()->name,
                "amount" => $coupon->first()->amount,
                "max_amount" => $coupon->first()->max_amount
            ], 200);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Use Referal Code
    public function useReferalCode(Request $req)
    {
        // Validasi Data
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
            // Check Referal Code
            $referalCode = ReferalCode::where([
                ['referal_code', $req->code],
                ['outlet_id', $req->outlet_id]
            ]);
            if (empty($referalCode->first())) {
                return response()->json([
                    'code' => 'Kode Tidak Terdaftar',
                ], 422);
            }
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Kode Referal Digunakan',
                'id' => $referalCode->first()->id,
                'is_percent' => 1,
                'name' => $referalCode->first()->referal_code,
                'amount' => $referalCode->first()->customer_discount / 100,
                'max_amount' => 0
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Checkout
    public function checkout(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            return DB::transaction(function () use ($req) {
                $coupon = Coupon::whereId($req->coupon_id)->first();
                if ($req->payment_method_id == Constant::$PAYMENT_OTHER) {
                    $paymentMethod = PaymentMethod::whereId($req->other_payment_method)->first();
                } else if ($req->payment_method_id == Constant::$PAYMENT_EWALLET) {
                    $paymentMethod = PaymentMethod::whereId($req->e_wallet_id)->first();
                } else if ($req->payment_method_id == Constant::$PAYMENT_EDC) {
                    $paymentMethod = PaymentMethod::whereId(Constant::$PAYMENT_EDC)->first();
                } else if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER) {
                    $paymentMethod = PaymentMethod::whereId($req->bank_account)->first();
                } else {
                    $paymentMethod = PaymentMethod::whereId($req->payment_method_id)->first();
                }
                $workstate = Workstate::whereId(Constant::$ORDER_PAID)->first();
                $finalCoupon = $req->coupon_amount + $req->referal_code_discount;
                // Query Insert Data To `orders` Table
                if ($req->order_type_id == 0) $req->order_type_id = 1;
                $order = new Order;
                $order->outlet_id = $req->outlet_id;
                $order->customer_type_id = $req->customer_type_id;
                $order->customer_id = $req->customer_id;
                $order->coupon_id = $coupon->id;
                $order->workstate_id = $workstate->id;
                $order->order_type_id = $req->order_type_id;
                $order->code = CashierHelper::generateCode($req);
                if ($req->custom_date != '') {
                    $time = date('H:i:s');
                    $order->transaction_date = date("Y-m-d H:i:s", strtotime($req->custom_date . " " . $time));
                } else {
                    $order->transaction_date = date("Y-m-d H:i:s");
                }
                $order->customer_type_name = $req->customer_type_name;
                $order->customer_name = $req->customer_name;
                $order->coupon_name = $coupon->name;
                $order->total_amount = $req->total;
                $order->final_amount = $req->final_total_after_tax;
                $order->total_promo_amount = $req->total_promo_amount;
                $order->membership_discount_amount = $req->membership_discount;
                $order->tax_amount = ($req->tax_amount / 100) * ($req->total - $req->total_promo_amount);
                $order->coupon_amount = $finalCoupon;
                $order->workstate_name = $workstate->name;
                $order->order_type_name = $req->order_type_name;
                $order->order_type_description = $req->order_type_description;
                $order->description = $req->notes;
                $order->save();
                if ($req->referal_code != '' && $req->referal_code_discount != 0) {
                    CashierHelper::storeReferalCodeHistory($order, $req);
                }
                $pointReward = false;
                if (Membership::where('customer_id', $req->customer_id)->first() != null) {
                    $pointReward = true;
                }
                // Query Insert Data To `payments` Table
                CashierHelper::storePayment($req, $order, $coupon, $paymentMethod);
                // Query Insert Data To `order_types` Table
                if ($req->order_type_id == '1') {
                    CashierHelper::storeOrderTable($req->order_table, $order->id, 'checkout');
                } else if ($req->order_type_id == '3') {    // Query Insert Data To `order_deliveries` Table
                    CashierHelper::storeOrderDelivery($req, $req->order_delivery, $order->id);
                    $order->customer_address = $req->order_delivery['customer_address'];
                    $order->save();
                } else if ($req->order_type_id == '5') {    // Query Insert Data To `order_services` Table
                    CashierHelper::storeOrderService($req, $req->order_service, $order->id);
                } else if ($req->order_type_id == '6') {    // Query Insert Data To `order_reservations` Table
                    CashierHelper::storeOrderReservation($req, $req->order_reservation, $order->id);
                }
                // Query Insert Data To `order_details` Table
                CashierHelper::storeOrderDetails($req, $order, 'checkout', $pointReward, $order->customer_id);
                $req->custom_date != '' ? $structDate = date('d-m-Y H:i', strtotime($req->custom_date . ' ' . date('H:i:s'))) : $structDate = date('d-m-Y H:i', strtotime($order->payment->created_at));
                // Return Success Message
                return response()->json([
                    'title' => 'success',
                    'message' => 'Transaksi Berhasil',
                    'outletName' => $order->outlet->name,
                    'outletAddress' => $order->outlet->address,
                    'structDate' => $structDate,
                    'structNumber' => $order->payment->payment_code,
                    'changeAmount' => $order->payment->change_amount,
                    'couponAmount' => $order->coupon_amount,
                    'taxAmount' => $order->tax_amount,
                    'paymentAmount' => $order->payment->payment_amount,
                    'voucherName' => $order->coupon_name,
                    'paymentMethodName' => $order->payment->payment_method_name,
                    'totalAfterDiscount' => $order->final_amount,
                    'notes' => $order->description
                ]);
            });
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Checkout Saved Order
    public function checkoutSavedOrder(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            return DB::transaction(function () use ($req) {
                $coupon = Coupon::whereId($req->coupon_id)->first();
                if ($req->payment_method_id == Constant::$PAYMENT_OTHER) {
                    $paymentMethod = PaymentMethod::whereId($req->other_payment_method)->first();
                } else if ($req->payment_method_id == Constant::$PAYMENT_EWALLET) {
                    $paymentMethod = PaymentMethod::whereId($req->e_wallet_id)->first();
                } else if ($req->payment_method_id == Constant::$PAYMENT_EDC) {
                    $paymentMethod = PaymentMethod::whereId(Constant::$PAYMENT_EDC)->first();
                } else if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER) {
                    $paymentMethod = PaymentMethod::whereId($req->bank_account)->first();
                } else {
                    $paymentMethod = PaymentMethod::whereId($req->payment_method_id)->first();
                }
                $workstate = Workstate::whereId(Constant::$ORDER_PAID)->first();
                $finalCoupon = $req->coupon_amount + $req->referal_code_discount;
                // Query Update Data To `orders` Table
                $order = Order::findOrFail($req->orderId);
                $order->outlet_id = $req->outlet_id;
                $order->customer_type_id = $req->customer_type_id;
                $order->customer_id = $req->customer_id;
                $order->coupon_id = $coupon->id;
                $order->workstate_id = $workstate->id;
                $order->order_type_id = $req->order_type_id;
                if ($req->custom_date != '') {
                    $time = date('H:i:s');
                    $order->transaction_date = date("Y-m-d H:i:s", strtotime($req->custom_date . " " . $time));
                } else {
                    $order->transaction_date = date("Y-m-d H:i:s");
                }
                $order->customer_type_name = $req->customer_type_name;
                $order->customer_name = $req->customer_name;
                $order->coupon_name = $req->coupon_name;
                $order->coupon_amount = $finalCoupon;
                $order->total_amount = $req->total;
                $order->final_amount = $req->final_total_after_tax;
                $order->total_promo_amount = $req->total_promo_amount;
                $order->membership_discount_amount = $req->membership_discount;
                $order->tax_amount = ($req->tax_amount / 100) * ($req->total - $req->total_promo_amount);
                $order->workstate_name = $workstate->name;
                $order->order_type_name = $req->order_type_name;
                $order->order_type_description = $req->order_type_description;
                $order->description = $req->notes;
                $order->save();
                if ($req->referal_code != '' && $req->referal_code_discount != 0) {
                    CashierHelper::storeReferalCodeHistory($order, $req);
                }
                $pointReward = false;
                if (Membership::where('customer_id', $req->customer_id)->first() != null) {
                    $pointReward = true;
                }
                // Query Insert Data To `order_types` Table
                if ($req->order_type_id == '1') {
                    CashierHelper::storeOrderTable($req->order_table, $order->id, 'checkoutSavedOrder');
                } else if ($req->order_type_id == '3') {    // Query Insert Data To `order_deliveries` Table
                    CashierHelper::storeOrderDelivery($req, $req->order_delivery, $order->id);
                    $order->customer_address = $req->order_delivery['customer_address'];
                    $order->save();
                } else if ($req->order_type_id == '5') {    // Query Insert Data To `order_services` Table
                    CashierHelper::storeOrderService($req, $req->order_service, $order->id);
                } else if ($req->order_type_id == '6') {    // Query Insert Data To `order_reservations` Table
                    CashierHelper::storeOrderReservation($req, $req->order_reservation, $order->id);
                }
                // Query Insert Data To `payments` Table
                CashierHelper::storePayment($req, $order, $coupon, $paymentMethod);
                // Delete Old `employee_commissions` Data
                EmployeeCommission::whereIn('order_detail_id', $order->orderDetailsId)->forceDelete();
                // Delete Old `order_details` Data
                OrderDetail::where('order_id', $req->order_id)->forceDelete();
                // Query Insert Data To `order_details` Table
                CashierHelper::storeOrderDetails($req, $order, 'checkout', $pointReward, $order->customer_id);
                $req->custom_date != '' ? $structDate = date('d-m-Y H:i', strtotime($req->custom_date . ' ' . date('H:i:s'))) : $structDate = date('d-m-Y H:i', strtotime($order->payment->created_at));
                // Return Success Message
                return response()->json([
                    'title' => 'success',
                    'message' => 'Transaksi Berhasil!',
                    'outletName' => $order->outlet->name,
                    'outletAddress' => $order->outlet->address,
                    'structDate' => $structDate,
                    'structNumber' => $order->payment->payment_code,
                    'changeAmount' => $order->payment->change_amount,
                    'couponAmount' => $order->coupon_amount,
                    'taxAmount' => $order->tax_amount,
                    'paymentAmount' => $order->payment->payment_amount,
                    'voucherName' => $order->coupon_name,
                    'paymentMethodName' => $order->payment->payment_method_name,
                    'totalAfterDiscount' => $order->final_amount,
                    'notes' => $order->description
                ]);
            });
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store
    public function store(Request $req)
    {
        $validator = $this->validation($req, false);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $order = DB::transaction(function () use ($req) {
                $coupon = Coupon::whereId($req->coupon_id)->first();
                $workstate = Workstate::whereId(1)->first();
                $finalCoupon = $req->coupon_amount + $req->referal_code_discount;
                // Query Insert Data To `orders` Table
                if ($req->order_type_id == 0) $req->order_type_id = 1;
                $order = new Order;
                $order->outlet_id = $req->outlet_id;
                $order->customer_type_id = $req->customer_type_id;
                $order->customer_id = $req->customer_id;
                $order->coupon_id = $coupon->id;
                $order->workstate_id = $workstate->id;
                $order->order_type_id = $req->order_type_id;
                $order->code = CashierHelper::generateCode($req);
                $order->transaction_date = date("Y-m-d H:i:s");
                $order->customer_type_name = $req->customer_type_name;
                $order->customer_name = $req->customer_name;
                $order->coupon_name = $req->coupon_name;
                $order->total_amount = $req->total;
                $order->final_amount = $req->tax_amount == 0 ? $order->total_amount : $req->final_total_after_tax;
                $order->total_promo_amount = $req->total_promo_amount;
                $order->membership_discount_amount = $req->membership_discount;
                $order->tax_amount = ($req->tax_amount / 100) * ($req->total - $req->total_promo_amount);
                $order->coupon_amount = $finalCoupon;
                $order->workstate_name = $workstate->name;
                $order->order_type_name = $req->order_type_name;
                $order->order_type_description = $req->order_type_description;
                $order->description = '';
                $order->save();
                // Query Insert Data To `order_tables` Table
                if ($req->order_type_id == '1') {
                    CashierHelper::storeOrderTable($req->order_table, $order->id, 'save');
                } else if ($req->order_type_id == '3') {    // Query Insert Data To `order_deliveries` Table
                    CashierHelper::storeOrderDelivery($req, $req->order_delivery, $order->id);
                    $order->customer_address = $req->order_delivery['customer_address'];
                    $order->save();
                } else if ($req->order_type_id == '5') {    // Query Insert Data To `order_services` Table
                    CashierHelper::storeOrderService($req, $req->order_service, $order->id);
                } else if ($req->order_type_id == '6') {    // Query Insert Data To `order_reservations` Table
                    CashierHelper::storeOrderReservation($req, $req->order_reservation, $order->id);
                }
                // Query Insert Data To `order_details` Table
                CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id);
                return $order;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Data Order!',
                'id' => $order->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update
    public function update(Request $req)
    {
        $validator = $this->validation($req, false);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $order = DB::transaction(function () use ($req) {
                $coupon = Coupon::whereId(1)->first();
                $workstate = Workstate::whereId(1)->first();
                // Query Update Data To `orders` Table
                if ($req->order_type_id == 0) $req->order_type_id = 1;
                $order = Order::findOrFail($req->order_id);
                $order->outlet_id = $req->outlet_id;
                $order->customer_type_id = $req->customer_type_id;
                $order->customer_id = $req->customer_id;
                $order->coupon_id = $coupon->id;
                $order->workstate_id = $workstate->id;
                $order->order_type_id = $req->order_type_id;
                $order->transaction_date = date("Y-m-d H:i:s");
                $order->customer_type_name = $req->customer_type_name;
                $order->customer_name = $req->customer_name;
                $order->coupon_name = $req->coupon_name;
                $order->total_amount = $req->total;
                $order->final_amount = $order->final_amount = $req->tax_amount == 0 ? $order->total_amount : $req->final_total_after_tax;
                $order->total_promo_amount = $req->total_promo_amount;
                $order->membership_discount_amount = $req->membership_discount;
                $order->tax_amount = ($req->tax_amount / 100) * ($req->total - $req->total_promo_amount);
                $order->coupon_amount = $req->coupon_amount;
                $order->workstate_name = $workstate->name;
                $order->order_type_name = $req->order_type_name;
                $order->order_type_description = $req->order_type_description;
                $order->description = '';
                $order->save();
                // Query Update Data To `order_tables` Table
                if ($req->order_type_id == '1') {
                    CashierHelper::storeOrderTable($req->order_table, $order->id, 'update');
                } else if ($req->order_type_id == '3') {    // Query Insert Data To `order_deliveries` Table
                    CashierHelper::storeOrderDelivery($req, $req->order_delivery, $order->id, 'update');
                    $order->customer_address = $req->order_delivery['customer_address'];
                    $order->save();
                } else if ($req->order_type_id == '5') {    // Query Insert Data To `order_services` Table
                    CashierHelper::storeOrderService($req, $req->order_service, $order->id, 'update');
                } else if ($req->order_type_id == '6') {    // Query Insert Data To `order_reservations` Table
                    CashierHelper::storeOrderReservation($req, $req->order_reservation, $order->id);
                }
                // Delete Old `employee_commissions` Data
                EmployeeCommission::whereIn('order_detail_id', $order->orderDetailsId)->forceDelete();
                // Delete Old `order_details` Data
                OrderDetail::where('order_id', $req->order_id)->forceDelete();
                // Query Insert Data To `order_details` Table
                CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id);
                return $order;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Data!',
                'id' => $order->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get print data
    public function getPrintData(Request $req, $id)
    {
        // $outletAddress = Outlet::select('address')->find($req->outlet_id);
        // $data = Payment::where('order_id', )

    }
}
