<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\OrderDetail;
use App\Models\PaymentMethod;
use App\Models\Workstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\CashierHelper;
use App\Models\Membership;
use App\Models\ReferalCode;

class CashierController extends Controller
{

    // Validation
    public function validation($req)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'customer_id' => 'required|numeric|exists:App\Models\Customer,id',
            'product_id.*' => 'required|numeric|exists:App\Models\Product,id',
            'quantity.*' => 'required|numeric'
        ];
        if ($req->payment_method_id == '2') {
            $rules['bank_id'] = 'required|exists:\App\Models\Bank,id';
            $rules['edc_struct'] = 'required';
            $rules['card_type'] = 'required';
            $rules['card_number'] = 'required|numeric';
        } else if ($req->payment_method_id == '3') {
            $rules['e_wallet_id'] = 'required';
        } else if ($req->payment_method_id == '4') {
            $rules['other_payment_method'] = 'required';
        }
        return Validator::make($req->all(), $rules);
    }


    // Get Product View Mode Table
    public function getProductTableMode(Request $req)
    {
        try {

            $product = Product::has('productXProductMaterials')->has('productCategory')->with('productXProductVariances')->where([
                ['outlet_id', $req->outlet_id],
                ['selling_type_id', 1],
                ['is_sales', 1]
            ]);

            // Filter Category
            if ($req->categoryId != null && $req->categoryId != 'all') {
                $product->where('product_category_id', $req->categoryId);
            }

            // Query Data
            return DataTables::of($product->get())
                ->addIndexColumn()
                ->addColumn('discount', function ($data) {
                    if (date('Y-m-d') > date('Y-m-d', strtotime($data->promo->end_date))) {
                        $promoAmount = '-';
                    } else {
                        if ($data->promo->amount != 0) {
                            if ($data->promo->is_percent == 1 && $data->promo->amount != 0) {
                                $promoAmount = 'Diskon ' . ($data->promo->amount * 100) . '%';
                            } else {
                                $promoAmount = 'Diskon ' . number_format($data->promo->amount, 0, null, '.');
                            }
                        } else {
                            $promoAmount = '';
                        }
                    }
                    return $promoAmount;
                })
                ->editColumn('sales_price', function ($data) {
                    return number_format($data->sales_price, 0, null, '.');
                })
                ->addColumn('is_percent', function ($data) {
                    return $data->promo->is_percent;
                })
                ->addColumn('raw_sales_price', function ($data) {
                    return $data->sales_price;
                })
                ->addColumn('promo_amount', function ($data) {
                    return $data->promo->amount;
                })
                ->addColumn('expired_date', function ($data) {
                    $expiredDate = null;
                    foreach ($data->productXProductMaterials as $productXProductMaterial) {
                        $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                        if ($currentExpiredDate != null) {
                            $expiredDate = round((strtotime(date('Y-m-d', strtotime($currentExpiredDate))) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                        } else {
                            $expiredDate = '';
                        }
                    }
                    return $expiredDate;
                })
                ->addColumn('is_expired', function($data) {
                    $isExpired = false;
                    foreach ($data->productXProductMaterials as $productXProductMaterial) {
                        $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                        if ($currentExpiredDate != null) {
                            $isExpired = true;
                        }
                    }
                    return $isExpired;
                })
                ->addColumn('stock', function ($data) {
                    $arr = [];
                    $manageStock = $data->maintain_stock;
                    foreach ($data->productXProductMaterials as $productXProductMaterial) {
                        $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                        array_push($arr, $stock);
                    }
                    if ($manageStock) {
                        return min($arr);
                    } else {
                        return 'Tanpa Stok';
                    }
                })
                ->addColumn('manage_stock', function ($data) {
                    return $data->manage_stock;
                })
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Use Coupon
    public function useCoupon(Request $req)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'code' => 'required',
            'total' => 'required'
        ], [
            'required' => 'Harap input kode kupon'
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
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
                'title' => 'success',
                'message' => 'Kupon Digunakan',
                'id' => $coupon->first()->id,
                'is_percent' => $coupon->first()->is_percent,
                'name' => $coupon->first()->name,
                'amount' => $coupon->first()->amount,
                'max_amount' => $coupon->first()->max_amount
            ]);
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

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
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


    // Checkout Order
    public function checkout(Request $req)
    {
        $validator = $this->validation($req);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {

            $coupon = Coupon::whereId($req->coupon_id)->first();
            $paymentMethod = PaymentMethod::whereId($req->payment_method_id)->first();
            $workstate = Workstate::whereId(2)->first();
            $finalCoupon = $req->coupon_amount + $req->referal_code_discount;

            // Query Insert Data To `orders` Table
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
            } else if ($req->order_type_id == '5') {    // Query Insert Data To `order_services` Table
                CashierHelper::storeOrderService($req, $req->order_service, $order->id);
            }

            // Query Insert Data To `order_details` Table
            CashierHelper::storeOrderDetails($req, $order, 'checkout', $pointReward, $order->customer_id);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Transaksi Berhasil',
                'outletName' => $order->outlet->name,
                'outletAddress' => $order->outlet->address,
                'structDate' => date('d-m-Y H:i', strtotime($order->payment->created_at)),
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

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Checkout Previously Saved Order
    public function checkoutSavedOrder(Request $req)
    {
        $validator = $this->validation($req);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {

            $coupon = Coupon::whereId($req->coupon_id)->first();
            $paymentMethod = PaymentMethod::whereId($req->payment_method_id)->first();
            $workstate = Workstate::whereId(2)->first();
            $finalCoupon = $req->coupon_amount + $req->referal_code_discount;

            // Query Update Data To `orders` Table
            $order = Order::findOrFail($req->orderId);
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
            } else if ($req->order_type_id == '5') {    // Query Insert Data To `order_services` Table
                CashierHelper::storeOrderService($req, $req->order_service, $order->id);
            }

            // Query Insert Data To `payments` Table
            CashierHelper::storePayment($req, $order, $coupon, $paymentMethod);

            // Delete Old `order_details` Data
            OrderDetail::where('order_id', $req->order_id)->delete();

            // Query Insert Data To `order_details` Table
            CashierHelper::storeOrderDetails($req, $order, 'checkout', $pointReward, $order->customer_id);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Transaksi Berhasil!',
                'outletName' => $order->outlet->name,
                'outletAddress' => $order->outlet->address,
                'structDate' => date('d-m-Y H:i', strtotime($order->payment->created_at)),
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
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Store Data
    public function store(Request $req)
    {
        $validator = $this->validation($req);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {

            $coupon = Coupon::whereId($req->coupon_id)->first();
            $workstate = Workstate::whereId(1)->first();
            $finalCoupon = $req->coupon_amount + $req->referal_code_discount;

            // Query Insert Data To `orders` Table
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
            $order->final_amount = $req->final_total_after_tax;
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
            } else if ($req->order_type_id == '5') {    // Query Insert Data To `order_services` Table
                CashierHelper::storeOrderService($req, $req->order_service, $order->id);
            }

            // Query Insert Data To `order_details` Table
            CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id);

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


    // Update Previously Saved Order
    public function update(Request $req)
    {
        $validator = $this->validation($req);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {

            $coupon = Coupon::whereId(1)->first();
            $workstate = Workstate::whereId(1)->first();

            // Query Update Data To `orders` Table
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
            $order->final_amount = $req->final_total_after_tax;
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
            } else if ($req->order_type_id == '5') {    // Query Insert Data To `order_services` Table
                CashierHelper::storeOrderService($req, $req->order_service, $order->id, 'update');
            }

            // Delete Old `order_details` Data
            OrderDetail::where('order_id', $req->order_id)->delete();

            // Query Insert Data To `order_details` Table
            CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id);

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

}
