<?php

namespace App\Helpers;

use App\Models\CommissionXEmployee;
use App\Models\Quotation;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Workstate;
use App\Models\OrderDetail;
use App\Models\OrderService;
use App\Models\OrderTable;
use App\Models\Coupon;
use App\Models\OrderDelivery;
use App\Models\Outlet;
use App\Models\Payment;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\ProductXProductMaterial;
use App\Models\Tables;
use App\Models\Customer;
use App\Models\EmployeeCommission;
use App\Models\Invoice;
use App\Models\MarketingFeeHistory;
use App\Models\Membership;
use App\Models\OrderReservation;
use App\Models\PickupOrder;
use App\Models\Po;
use App\Models\Product;
use App\Models\ReferalCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;

class CashierHelper
{

    // store new customer - TODO check functionality
    public static function storeNewCustomer($req, $data, $orderId, $purpose)
    {
        if ($purpose == 'update') {
            $customer = Customer::find($req->customer_id);
        } else {
            $customer = new Customer;
        }
        $customer->outlet_id = $req->outlet_id;
        $customer->name = $data['customer_name'];
        $customer->phone = $data['customer_phone'];
        if (array_key_exists('customer_email', $data)) $customer->email = $data['customer_email'];
        if (array_key_exists('customer_address', $data)) $customer->address = $data['customer_address'];
        $customer->save();
        $order = Order::find($orderId);
        if ($order) {
            $order->customer_id = $customer->id;
            $order->customer_name = $customer->name;
            $order->save();
        }
    }

    // store order table
    public static function storeOrderTable($data, $orderId, $purpose, $selfService = false)
    {
        if (Util::checkJSON($data))
            $data = json_decode($data, true);
        // no table used
        if ($data == "null" || empty($data)) {
            $db = new OrderTable;
            $db->order_id = $orderId;
            $db->save();
            if (!$selfService) {
                Order::findOrFail($orderId)->update(['order_type_name' => 'Transaksi Ditempat']);
            }
            return;
        }
        if ($purpose == 'update') {
            OrderTable::where('order_id', $orderId)->delete();
            DB::table('tables')->update(['is_available' => 1]);
        } else if ($purpose == 'checkoutSavedOrder') {
            OrderTable::where('order_id', $orderId)->delete();
        }
        // store table usage
        foreach ($data as $table) {
            if ($purpose == 'checkoutSavedOrder') {
                $db = new OrderTable;
                Tables::whereId($table['table_id'])->update(['is_available' => 1]);
            } else if ($purpose == 'update') {
                $db = new OrderTable;
                Tables::whereId($table['table_id'])->update(['is_available' => 0]);
            } else if ($purpose == 'save') {
                $db = new OrderTable;
                Tables::whereId($table['table_id'])->update(['is_available' => 0]);
            } else {
                $db = new OrderTable;
            }
            $db->order_id = $orderId;
            $db->table_id = $table['table_id'];
            $db->people_number = $table['capacity'];
            $db->save();
        }
    }

    // store order service
    public static function storeOrderService($req, $data, $orderId, $purpose = '')
    {
        if (Util::checkJSON($data))
            $data = json_decode($data, true);
        // get workstate        
        $workstate = Workstate::whereId($data['workstate_id'])->first();
        // receive time
        $concatedReceiveTime = $data['receive_date'] . $data['receive_time'];
        $finalReceiveTime = date('Y-m-d H:i:s', strtotime("$concatedReceiveTime"));
        $concatedFinishtime = $data['finish_date'] . $data['finish_time'];
        // finish time
        if ($concatedFinishtime == "") {
            $finalFinishTime = '-';
        } else {
            $finalFinishTime = date('Y-m-d H:i:s', strtotime($concatedFinishtime));
        }
        // take time
        $concatedTakeTime = $data['take_date'] . $data['take_time'];
        if ($concatedTakeTime == "")
            $finalTakeTime = '-';
        else
            $finalTakeTime = date('Y-m-d H:i:s', strtotime($concatedTakeTime));
        // check purpose
        $service = new OrderService;
        if ($purpose == 'update') {
            $getService = OrderService::where('order_id', $orderId)->first();
            if ($getService) $service = $getService;
        }
        // inserting data
        $service->outlet_id = $req->outlet_id;
        $service->order_id = $orderId;
        $service->workstate_id = $workstate->id;
        $service->receive_time = $finalReceiveTime;
        $service->taker_name = $data['taker_name'] == '' ? $data['customer_name'] : $data['taker_name'];
        $service->receiver_name = $data['customer_name'];
        if ($finalTakeTime != '-') $service->take_time = $finalTakeTime;
        if ($finalFinishTime != '-') $service->finish_time = $finalFinishTime;
        $service->workstate_name = $workstate->name;
        $service->description = $data['description'];
        $service->save();
        // create new customer based on inserted data
        if (array_key_exists('save_customer', $data) && isset($data['save_customer']) && $data['save_customer'] == 1) {
            CashierHelper::storeNewCustomer($req, $data, $orderId, $purpose);
        }
    }

    // store order delivery
    public static function storeOrderDelivery($req, $data, $orderId, $purpose = '')
    {
        $agent = null;
        $vehicle = null;
        if (Util::checkJSON($data))
            $data = json_decode($data, true);
        $workstate = Workstate::find(3);
        // find user
        if (array_key_exists('agent_id', $data) && $data['agent_id'] != '')
            $agent = User::find($data['agent_id']);
        // find vehicle
        if (array_key_exists('vehicle_id', $data) && $data['vehicle_id'] != '')
            $vehicle = Vehicle::find($data['vehicle_id']);
        // check pupose
        $delivery = new OrderDelivery;
        if ($purpose == 'update') {
            $getDelivery = OrderDelivery::where('order_id', $orderId)->first();
            if ($getDelivery) $delivery = $getDelivery;
        }
        // inserting data
        $delivery->outlet_id = $req->outlet_id;
        $delivery->order_id = $orderId;
        if ($agent) {
            $delivery->agent_id = $agent->id;
            $delivery->agent_name = $agent->name;
        }
        if ($vehicle) {
            $delivery->vehicle_id = $vehicle->id;
            $delivery->vehicle_name = $vehicle->name;
        }
        if (isset($data['customer_id']) && $data['customer_id'] != null && $data['customer_id'] != '')
            $delivery->customer_id = $data['customer_id'];
        $delivery->recipient_name = $data['customer_name'];
        $delivery->phone = $data['customer_phone'];
        $delivery->address = $data['customer_address'];
        $delivery->workstate_id = $workstate->id;
        $delivery->workstate_name = $workstate->name;
        $delivery->delivery_date = date('Y-m-d H:i:s');
        $delivery->city = $data['city'];
        $delivery->postal_fee = $data['postal_fee'];
        $delivery->no_shipping = $data['no_shipping'];
        $delivery->description = $data['description'];
        $delivery->save();
        // create new customer based on inserted data
        if (isset($data['save_customer']) && $data['save_customer'] == 1) {
            CashierHelper::storeNewCustomer($req, $data, $orderId, $purpose);
        }
    }

    // store order reservation
    public static function storeOrderReservation($req, $data, $orderId, $purpose = '')
    {
        if (Util::checkJSON($data))
            $data = json_decode($data, true);
        // workstate
        $workstate = Workstate::whereId(9)->first();
        // check pupose
        $reservation = new OrderReservation;
        if ($purpose == 'update') {
            $getReserVation = OrderReservation::where('order_id', $orderId)->first();
            if ($getReserVation) $reservation = $getReserVation;
        }
        // inserting data
        $reservation->outlet_id = $req->outlet_id;
        $reservation->order_id = $orderId;
        $reservation->workstate_id = $workstate->id;
        $reservation->workstate_name = $workstate->name;
        $reservation->reservation_date = $data['reservation_date'];
        $reservation->reservation_end_date = $data['reservation_end_date'];
        $reservation->time_begin = $data['time_begin'];
        $reservation->time_end = $data['time_end'];
        $reservation->customer_name = $data['customer_name'];
        $reservation->phone = $data['customer_phone'];
        $reservation->email = $data['email'];
        $reservation->description = $data['description'];
        $reservation->save();
        // create new customer based on inserted data
        if (isset($data['save_customer']) && $data['save_customer'] == 1) {
            CashierHelper::storeNewCustomer($req, $data, $orderId, $purpose);
        }
    }

    // store order pickup
    public static function storeOrderPickup($req, $data, $orderId, $isUpdate = false)
    {
        if (Util::checkJSON($data))
            $data = json_decode($data, true);
        $agent = null;
        $vehicle = null;
        // get agent
        if (isset($data['user_id']) && $data['user_id'] != null && $data['user_id'] != '')
            $agent = User::find($data['user_id']);
        // get vehicle
        if (isset($data['vehicle_id']) && $data['vehicle_id'] != null && $data['vehicle_id'] != '')
            $vehicle = Vehicle::find($data['vehicle_id']);
        // check is update
        if (isset($data['id']) && $data['id'] != '') {
            $pickup = PickupOrder::find($data['id']);
            if (!$pickup) $pickup = new PickupOrder();
        } else {
            $pickup = new PickupOrder();
        }
        if ($isUpdate) {
            $getPickup = PickupOrder::where('order_id', $orderId)->first();
            if ($getPickup) $pickup = $getPickup;
        }
        // inserting data
        $pickup->outlet_id = $req->outlet_id;
        $pickup->order_id = $orderId;
        $concatedPickupTime = $data['pickup_date'] . $data['pickup_time'];
        $finalPickupTime = date('Y-m-d H:i:s', strtotime("$concatedPickupTime"));
        $pickup->pickup_date = $finalPickupTime;
        $pickup->workstate_id = $data['workstate_id'];
        if ($agent) {
            $pickup->user_id = $agent->id;
            $pickup->user_name = $agent->name;
        }
        if ($vehicle) {
            $pickup->vehicle_id = $vehicle->id;
            $pickup->vehicle_name = $vehicle->name;
        }
        if (isset($data['customer_id']) && $data['customer_id'] != null && $data['customer_id'] != '')
            $pickup->customer_id = $data['customer_id'];
        $pickup->customer_name = $data['customer_name'];
        $pickup->customer_phone = $data['customer_phone'];
        $pickup->customer_address = $data['customer_address'];
        if ($isUpdate)
            $filePath = $pickup->image;
        else
            $filePath = Constant::$PICKUP_DEFAULT_FILEPATH;
        // upload image
        if ($req->has('pickup_image')) {
            $image = $req->file('pickup_image');
            $imageName = time() . Str::slug("penjemputan-" . $data['pickup_date']) . '.' . $image->getClientOriginalExtension();
            $compressedImg = Image::make($image->getRealPath());
            $compressedImg->resize(null, 211, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->encode('jpg', 50);
            try {
                // upload image s3
                $filePath = StorageHelper::store("/images/pickup-list/", $imageName, $compressedImg, true);
            } catch (\Exception $e) {
                return response()->json([
                    'title' => 'warning',
                    'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                    'exception' => $e->getMessage()
                ], 422);
            }
        }
        $pickup->image = $filePath;
        $pickup->item_type_id = $data['item_type_id'];
        $pickup->description = $data['description'];
        $pickup->save();
        // create new customer based on inserted data
        if (isset($data['save_customer']) && $data['save_customer'] == 1) {
            CashierHelper::storeNewCustomer($req, $data, $orderId, $isUpdate ? 'update' : '');
        }
        // insert delivery data
        if (array_key_exists('is_delivery', $data) && $data['is_delivery'] == 1) {
            $newData = [
                'agent_id' => $data['agent_id'],
                'postal_fee' => $data['postal_fee'],
                'no_shipping' => $data['no_shipping'],
                'city' => $data['city']
            ];
            foreach ($data as $key => $value) {
                if (str_contains($key, 'delivery_')) {
                    $newData[str_replace('delivery_', '', $key)] = $value;
                    // array_push($newData, [str_replace('delivery_', '', $key) => $value]);
                }
            }
            CashierHelper::storeOrderDelivery($req, $newData, $orderId);
        }
    }

    // Generate Payment Transaction Code
    public static function generateCode($req)
    {
        $resultCode = '';
        $dateCode = date('ymd');
        $payment = Order::where('outlet_id', $req->outlet_id)->orderByDesc('id')->first();
        $outlet = Outlet::whereId($req->outlet_id)->first();
        if (empty($payment)) {
            $resultCode = '000001';
        } else {
            if (date('Y-m-d', strtotime($payment->created_at)) != date('Y-m-d')) {
                $resultCode = '00001';
            } else {
                $latestPaymentcode = intVal(substr($payment->code, -6));
                $latestPaymentcode += 1;
                $resultCode = str_pad($latestPaymentcode, 6, 0, STR_PAD_LEFT);
                if (strlen($resultCode) > 6) {
                    $resultCode = substr($resultCode, (strlen($resultCode) - 6));
                }
            }
        }
        return '#' . $outlet->code .  $dateCode . $resultCode;
    }

    // generate sale order code
    public static function generateSaleOrderCode($req)
    {
        $resultCode = '';
        $payment = Order::whereDate('created_at', date('Y-m-d'))->where('outlet_id', $req->outlet_id);
        if ($payment->count() == 999) {
            $resultCode = "999";
        } else {
            $resultCode = str_pad(($payment->count() + 1), 3, 0, STR_PAD_LEFT);
        }
        return "SO-" . date('Ymd') . $resultCode;
    }

    // generate sale order code
    public static function generateQuotationCode($req)
    {
        $resultCode = '';
        $payment = Quotation::whereDate('created_at', date('Y-m-d'))->where('outlet_id', $req->outlet_id);
        if ($payment->count() == 999) {
            $resultCode = "999";
        } else {
            $resultCode = str_pad(($payment->count() + 1), 3, 0, STR_PAD_LEFT);
        }
        return "QO-" . date('Ymd') . $resultCode;
    }

    // generate invoice code
    public static function generateInvoiceCode($req)
    {
        $resultCode = '';
        $payment = Invoice::whereDate('created_at', date('Y-m-d'))->where('outlet_id', $req->outlet_id);
        if ($payment->count() == 999) {
            $resultCode = "999";
        } else {
            $resultCode = str_pad(($payment->count() + 1), 3, 0, STR_PAD_LEFT);
        }
        return "INV-" . date('Ymd') . $resultCode;
    }

    // Mengurangi Stock di Inventori
    public static function countStock($item)
    {
        if ($item['is_bundle'] == 0) {
            $datas = ProductXProductMaterial::where('product_id', $item['product_id'])->get();
            foreach ($datas as $data) {
                $availableStock = $data->productMaterial->inventory->quantity;
                $availableStock = $availableStock - ($data->quantity * $item['quantity']);
                if ($data->product->maintain_stock == 1) {
                    Inventory::where('product_material_id', $data->product_material_id)->update(['quantity' => $availableStock]);
                }
            }
        } else if ($item['is_bundle'] == 1) {
            $product = Product::find($item['product_id']);
            foreach ($product->parentProductBundle as $value) {
                $datas = ProductXProductMaterial::where('product_id', $value->content_product_id)->get();
                foreach ($datas as $data) {
                    $availableStock = $data->productMaterial->inventory->quantity;
                    $availableStock = $availableStock - (($data->quantity * $value->quantity) * $item['quantity']);
                    if ($data->product->maintain_stock == 1) {
                        Inventory::where('product_material_id', $data->product_material_id)->update(['quantity' => $availableStock]);
                    }
                }
            }
        }
    }

    // Void Order Stok Re-count
    public static function restoreStock($orderDetail)
    {
        $datas = ProductXProductMaterial::where('product_id', $orderDetail->product_id)->get();
        foreach ($datas as $data) {
            $po = new Po;
            $po->outlet_id = $orderDetail->outlet_id;
            $po->product_material_id = $data->product_material_id;
            $po->po_date = date('Y-m-d H:i:s');
            $po->quantity = $data->quantity * $orderDetail->quantity;
            $po->unit_price = 0;
            $po->total_amount = 0;
            $po->save();
            StockJournalHelper::storeFromPo($po);
        }
    }

    // store order details
    public static function storeOrderDetails($req, $order, $purpose, $pointReward, $customerId, $command = '', Coupon $coupon = null)
    {
        $request = $req['request'];
        if (Util::checkJSON($request)) {
            $request = json_decode($request, true);
        }
        $countStock = null;
        $sumQuantity = 1;
        foreach ($request as $item) {
            if ($item['quantity'] != 0) {
                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_status_id = 1;
                if ($item['is_quote'] == 0)
                    $orderDetail->promo_id = $item['promo_id'] ?? 0;
                $orderDetail->product_id = $item['product_id'];
                $orderDetail->product_variance_id = $item['product_varian_id'];
                $orderDetail->product_name = $item['product_name'];
                // divide order
                if ($command == 'divide_order' || $command == 'split_order') {
                    // delete old order details data
                    OrderDetail::where([
                        ['product_id', $item['product_id']],
                        ['order_id', $order->id]
                    ])->forceDelete();
                    if ($command == 'divide_order') {
                        $orderDetail->quantity = $item['quantity'];
                    } else {
                        $orderDetail->quantity = ($item['default_quantity'] - $item['divided_quantity']);
                    }
                } else {
                    $orderDetail->quantity = $item['quantity'];
                }
                $orderDetail->amount = $item['product_price'];
                $orderDetail->default_amount = $item['default_price'];
                $unitAmount = 0;
                $productXProductMaterials = ProductXProductMaterial::where('product_id', $item['product_id'])->get();
                foreach ($productXProductMaterials as $key => $material) {
                    $unitAmount += $material->total_unit_price * $item['quantity'];
                }
                $orderDetail->unit_amount = $unitAmount;
                if ($item['is_quote'] == 0)
                    $orderDetail->promo_amount = $item['product_promo'];
                if (array_key_exists('promo', $item) && $item['promo'] != null && $item['is_quote'] == 0)
                    $orderDetail->promo_percentage_amount = $item['promo']['amount'];
                $orderDetail->total_amount = $item['subtotal'];
                $taxAmount = 0;
                $quotedTaxAmount = 0;
                if ($order->tax_amount != 0) {
                    $taxAmount = ($req->tax_percentage / 100) * ($orderDetail->total_amount - ($orderDetail->promo_amount * $orderDetail->quantity));
                    $quotedTaxAmount = ($req->tax_percentage / 100) * ($item['subtotal_after_quote']);
                    if ($item['is_quote'] == 0)
                        $orderDetail->tax_amount = $taxAmount;
                    else
                        $orderDetail->tax_amount = $quotedTaxAmount;
                } else {
                    $orderDetail->tax_amount = $order->tax_amount;
                }
                // set referal discount amount
                $referalPercentage = $order->referal_discount_amount / ($order->total_amount - $order->total_promo_amount + $order->tax_amount);
                $orderDetail->referal_discount_amount = round($referalPercentage * ($orderDetail->total_amount + $orderDetail->tax_amount - ($orderDetail->promo_amount * $orderDetail->quantity)));
                // set coupon amount
                if (!$coupon)
                    $coupon = Coupon::find($order->coupon_id);
                if ($order->coupon_id != null && $order->coupon_id != 1 && $coupon != null) {
                    $couponAmount = $coupon->amount;
                    $couponMaxAmount = intval($coupon->max_amount);
                    $couponIsPercent = $coupon->is_percent;
                    if ($couponIsPercent == 1) {
                        $couponAmount = ($orderDetail->total_amount + $orderDetail->tax_amount - ($orderDetail->promo_amount * $orderDetail->quantity)) * $couponAmount;
                        if ($couponAmount > $couponMaxAmount && $couponMaxAmount != 0) $couponAmount = $couponMaxAmount;
                    } else {
                        $couponPercentage = $couponAmount / ($order->total_amount + $order->tax_amount);
                        $couponAmount = ($orderDetail->total_amount + $orderDetail->tax_amount - ($orderDetail->promo_amount * $orderDetail->quantity)) * $couponPercentage;
                    }
                    $orderDetail->coupon_amount = $couponAmount + $orderDetail->referal_discount_amount;
                }
                // set membership discount
                $membershipPercentage = $order->membership_discount_amount / ($order->total_amount - $order->total_promo_amount + $order->tax_amount);
                $membershipAmount = round(($orderDetail->total_amount - ($orderDetail->promo_amount * $orderDetail->quantity) + $orderDetail->tax_amount) * $membershipPercentage);
                $orderDetail->membership_discount_amount = $membershipAmount;
                $orderDetail->allow_quote_price = array_key_exists('allow_quote_price', $item) ? $item['allow_quote_price'] : 0;
                $orderDetail->allow_quote_quantity = array_key_exists('allow_quote_quantity', $item) ? $item['allow_quote_quantity'] : 0;
                $orderDetail->final_amount = ($orderDetail->total_amount - $orderDetail->coupon_amount - $orderDetail->membership_discount_amount - $orderDetail->referal_discount_amount - ($orderDetail->promo_amount * $orderDetail->quantity) + $taxAmount);
                $orderDetail->final_amount_after_quote = $item['subtotal_after_quote'] - $membershipAmount - $orderDetail->coupon_amount - $orderDetail->referal_discount_amount + $quotedTaxAmount;
                $orderDetail->is_quote = array_key_exists('is_quote', $item) ? $item['is_quote'] : 0;
                $orderDetail->item_notes = $item['notes'];
                // if checkout
                if ($purpose == 'checkout') {
                    // production room status
                    $orderDetail->product_status_id = 3;
                }
                $orderDetail->is_employee_commission = $item['is_employee_commission'];                
                $orderDetail->is_commission_percent = $item['is_commission_percent'];
                $orderDetail->commission_amount = $item['commission_amount'];
                $orderDetail->online_reseller_id = $item['online_reseller_id'];
                $orderDetail->employees_id = json_encode($item['employees']);
                $orderDetail->save();
                // employee commission (if enabled)
                if ($orderDetail->is_employee_commission == 1 && $purpose == 'checkout') {
                    $employeeCount = count($item['employees']);
                    // insert to `employee_commissions` table
                    foreach ($item['employees'] as $value) {
                        $commissionXEmployee = CommissionXEmployee::where('employee_id', $value['id'])->first();
                        $employeeAmount = $commissionXEmployee->commission_amount ?? 0;
                        if ($commissionXEmployee != null) {
                            if ($commissionXEmployee->is_percent == 1) {
                                $feeAmount = ($orderDetail->amount * $employeeAmount / 100) * $item['quantity'] / $employeeCount;
                            } else {
                                $feeAmount = $employeeAmount * $item['quantity'] / $employeeCount;
                            }
                            $commission = new EmployeeCommission();
                            // get employee latest fee total (saldo)
                            $latestSaldo = EmployeeCommission::where([
                                ['user_id', $value['id']],
                                ['order_workstate_id', 2]
                            ])->orderBy('created_at', 'DESC')
                                ->first()->saldo ?? 0;
                            $commission->outlet_id = $req->outlet_id;
                            $commission->user_id = $value['id'];
                            $commission->order_detail_id = $orderDetail->id;
                            $commission->fee_amount = $feeAmount;
                            $commission->claim_amount = 0;
                            $commission->saldo = $latestSaldo + $feeAmount;
                            $commission->order_workstate_id = $order->workstate_id;
                            $commission->save();
                        }
                    }
                }
                $sumQuantity += $item['quantity'];
                $item['manage_stock'] == 1 ? $countStock = true : $countStock = false;
                // if checkout
                if ($purpose == 'checkout') {
                    // count stock
                    if ($countStock) {
                        CashierHelper::countStock($item);
                        StockJournalHelper::storeFromOrderDetail($orderDetail);
                    }
                }
            }
        }
        // point reward for membership
        if ($pointReward && $customerId != 1) {
            $membership = Membership::where('customer_id', $customerId)->first();
            $membership->point_reward = $membership->point_reward + $sumQuantity;
            $membership->point_balance = $membership->point_balance + $sumQuantity;
            $membership->save();
        }
    }

    // Store Data to `payments` Table
    public static function storePayment($req, $order, $coupon, $paymentMethod)
    {
        $methodId = '1';
        if ($order->is_quote == 1)
            $nonCashPaymentAmount = $req->quoted_final_total_after_tax;
        else
            $nonCashPaymentAmount = $req->final_total_after_tax;
        $payment = new Payment;
        $payment->outlet_id = $req->outlet_id;
        $payment->order_id = $order->id;
        $payment->coupon_id = $coupon->id;
        $payment->customer_id = $req->customer_id;
        $payment->user_id = $req->user_id;
        $payment->payment_code = CashierHelper::generateCode($req);
        $payment->payment_amount = $req->cash_payment_amount;
        if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER) {
            $methodId = $req->bank_account;
            $payment->payment_amount = $nonCashPaymentAmount;
        } else if ($req->payment_method_id == Constant::$PAYMENT_EDC) {
            $methodId = Constant::$PAYMENT_EDC;
            $payment->bank_id = $req->bank_id;
            $payment->card_type = $req->card_type;
            $payment->card_number = $req->card_number;
            $payment->struct_edc = $req->struct_edc;
            $payment->payment_amount = $nonCashPaymentAmount;
        } else if ($req->payment_method_id == Constant::$PAYMENT_EWALLET) {
            $methodId = $req->e_wallet_id;
            $payment->e_wallet_id = $req->e_wallet_id;
            $payment->payment_amount = $nonCashPaymentAmount;
        } else if ($req->payment_method_id == Constant::$PAYMENT_OTHER) {
            $methodId = $req->other_payment_method;
            $payment->payment_amount = $nonCashPaymentAmount;
        }
        $payment->payment_method_id = $methodId;
        $payment->payment_method_name = $paymentMethod->name;
        $payment->customer_name = $req->customer_name;
        $payment->user_name = $req->user_name;
        $payment->total_amount = $req->total;
        $payment->final_amount = $req->final_total_after_tax;
        $payment->final_amount_after_quote = $order->final_amount_after_quote;
        $payment->is_quote = $order->is_quote;
        $payment->coupon_amount = $req->coupon_amount;
        $payment->total_promo_amount = $req->total_promo_amount;
        $payment->membership_discount_amount = $req->membership_discount;
        $payment->tax_amount = $req->has('tax_amount') ? $req->tax_amount : 0;
        $payment->change_amount = $req->change_amount;
        $payment->description = $req->notes;
        $payment->save();
    }

    // Referal Code History
    public static function storeReferalCodeHistory($order, $req)
    {
        $referalCode = ReferalCode::where([
            ['referal_code', $req->referal_code],
            ['outlet_id', $order->outlet_id]
        ])->first();
        $marketingCashback = $referalCode->marketing_cashback_type == 1 ? ($order->final_amount * $referalCode->marketing_cashback / 100) : $referalCode->marketing_cashback;
        $saldoBefore = MarketingFeeHistory::where('outlet_id', $order->outlet_id)->orderBy('id', 'DESC')->first()->saldo ?? 0;
        $feeHistory = new MarketingFeeHistory();
        $feeHistory->outlet_id = $order->outlet_id;
        $feeHistory->marketing_partner_id = $referalCode->marketing_partner_id ?? 0;
        $feeHistory->marketing_partner_name = $referalCode->marketing_partner_name ?? '';
        $feeHistory->date = $order->transaction_date;
        $feeHistory->claim_amount = 0;
        $feeHistory->fee_amount = $marketingCashback;
        $feeHistory->saldo = $saldoBefore + $marketingCashback;
        $feeHistory->notes = '';
        $feeHistory->save();
        $referalCode = $referalCode->first();
        $referalCode->marketing_fee_saldo = $feeHistory->saldo;
        $referalCode->save();
    }

    // check order items print destination (kitchen / bar)
    public static function getItemsPrintDestination($items)
    {
        $arrProductId = [];
        if (Util::checkJSON($items)) {
            $items = json_decode($items, true);
        }
        foreach ($items as $item) {
            array_push($arrProductId, $item['product_id']);
        }
        return Product::whereIn('id', $arrProductId)
            ->select('room_type')
            ->groupBy('room_type')
            ->get()
            ->pluck('room_type');
    }
}
