<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\OrderDelivery;
use App\Models\OrderService;
use App\Models\OrderDetail;
use App\Models\Outlet;
use App\Models\PaymentMethod;
use App\Models\ProductXProductMaterial;
use App\Models\Vehicle;
use App\Models\Workstate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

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
        }
        return Validator::make($req->all(), $rules);
    }


    // Generate Payment Transaction Code
    public function generateCode($req)
    {
        $resultCode = '';
        $dateCode = date('ymd');
        $payment = Payment::orderByDesc('id')->first();
        $outlet = Outlet::whereId($req->outlet_id)->first();
        if (empty($payment)) {
            $resultCode = '000001';
        } else {
            if (date('Y-m-d', strtotime($payment->created_at)) != date('Y-m-d')) {
                $resultCode = '00001';
            } else {
                $latestPaymentcode = intVal(substr($payment->payment_code, -6));
                $latestPaymentcode += 1;
                $resultCode = str_pad($latestPaymentcode, 6, 0, STR_PAD_LEFT);
                if (strlen($resultCode) > 6) {
                    $resultCode = substr($resultCode, (strlen($resultCode) - 6));
                }
            }
        }
        return '#' . $outlet->code .  $dateCode . $resultCode;
    }


    // Mengurangi Stock di Inventori
    public function countStock($item)
    {
        $datas = ProductXProductMaterial::where('product_id', $item['product_id'])->get();
        foreach ($datas as $data) {
            $availableStock = $data->productMaterial->inventory->quantity;
            $availableStock = $availableStock - ($data->quantity * $item['quantity']);
            Inventory::where('product_material_id', $data->product_material_id)->update(['quantity' => $availableStock]);
        }
    }


    // Search Product By Name - Cashier Page
    public function search(Request $req)
    {
        return Product::has('productXProductMaterials')->where('name', 'like', "%$req->search%")->where('is_sales', 1)->where('selling_type_id', 1)
        ->with('productImage:id,name', 'promo:id,amount,is_percent')->get()->map(function($item) {
            $arr = [];
            foreach ($item->productXProductMaterials as $productXProductMaterial) {
                $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                array_push($arr, $stock);
            }
            $item['stock'] = $arr;
            return $item;
        });
    }


    // Filter Product By Category - Cashier Page
    public function filterCategory(Request $req)
    {
        $product = Product::has('productXProductMaterials')->with('productImage:id,name', 'promo:id,amount,is_percent');

        if ($req->categoryId !== 'all') {
            $product->where('product_category_id', $req->categoryId)->where('is_sales', 1)->where('selling_type_id', 1);
        } else {
            $product->where('is_sales', 1)->where('selling_type_id', 1);
        }

        return $product->get()->map(function($item) {
            $arr = [];
            foreach ($item->productXProductMaterials as $productXProductMaterial) {
                $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                array_push($arr, $stock);
            }
            $item['stock'] = $arr;
            return $item;
        });
    }


    // Use Coupon
    public function useCoupon(Request $req)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'code' => 'required',
            'total' => 'required'
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Check Coupon Name
            $coupon = Coupon::where('name', $req->code);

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


    // Get Previously Saved Orders List - Cashier Page
    public function getSavedOrder(Request $req)
    {
        $data = Order::has('workstate')->whereHas('orderDetails.product', function (Builder $query) {
            $query->where('selling_type_id', 1);
        });

        if ($req->startDate && $req->endDate) {
            $data->whereBetween('transaction_date', [$req->startDate, $req->endDate]);
        }

        return DataTables::of($data->orderBy('workstate_id')->get())
            ->addIndexColumn()
            ->removeColumn('id')
            ->editColumn('customer_name', function ($data) {
                return $data->customer_name . ' - ' . $data->customer->phone;
            })
            ->addColumn('address', function ($data) {
                $data->customer_id == 1 ? $address = '-' : $address = $data->customer->address;
                return $address;
            })
            ->addColumn('order_type_name', function($data) {
                $data->orderType->id == 1 ? $orderTypeName = 'Dine-in' : $orderTypeName = $data->orderType->name;
                return $orderTypeName;
            })
            ->addColumn('action', function ($data) {
                $modal = 'order';
                return view('component.cashier_modal_table_action_column', compact('data', 'modal'))->render();
            })
            ->editColumn('transaction_date', function ($data) {
                return date('d-m-Y H:i', strtotime($data->transaction_date));
            })
            ->make(true);
    }


    // Get Previously Saved Order Details
    public function getSavedOrderDetail($orderId)
    {
        return OrderDetail::whereHas('order', function (Builder $query) use ($orderId) {
            $query->where('id', $orderId);
        })->whereHas('product.productXProductMaterials', function(Builder $query) {
            $query->where('is_default', 1);
        })->get()->map(function($item) {
            $item['available_stock'] = $item->product->productXProductMaterials[0]->productMaterial->inventory->quantity;
            return $item;
        });
    }


    // Store Order Delivery
    public function storeOrderDelivery($req, $data, $orderId)
    {
        $agent = User::whereId($data['agent_id'])->first();
        $workstate = Workstate::whereId(3)->first();
        $vehicle = Vehicle::whereId(1)->first();

        $delivery = new OrderDelivery;
        $delivery->outlet_id = $req->outlet_id;
        $delivery->order_id = $orderId;
        $delivery->agent_id = $agent->id;
        $delivery->vehicle_id = $vehicle->id;
        $delivery->workstate_id = $workstate->id;
        $delivery->agent_name = $agent->name;
        $delivery->vehicle_name = $vehicle->name;
        $delivery->workstate_name = $workstate->name;
        $delivery->delivery_date = date('Y-m-d H:i:s');

        $delivery->recipient_name = $data['recipient_name'];
        $delivery->postal_fee = $data['postal_fee'];
        $delivery->address = $data['address'];
        $delivery->phone = $data['phone'];
        $delivery->city = $data['city'];
        $delivery->email = $data['email'];
        $delivery->no_shipping = $data['no_shipping'];
        // $delivery->description = $data['description'];
        $delivery->save();
    }


    // Store Order Service
    public function storeOrderService($req, $data, $orderId)
    {
        $concatedReceiveTime = $data['receive_date'] . $data['receive_time'];
        $finalReceiveTime = date('Y-m-d H:i:s', strtotime("$concatedReceiveTime"));
        $concatedFinishtime = $data['finish_date'] . $data['finish_time'];
        $finalFinishTime = date('Y-m-d H:i:s', strtotime($concatedFinishtime));
        $concatedTakeTime = $data['take_date'] . $data['take_time'];
        $finalTakeTime = date('Y-m-d H:i:s', strtotime($concatedTakeTime));

        $service = new OrderService;
        $service->outlet_id = $req->outlet_id;
        $service->order_id = $orderId;
        $service->workstate_id = $data['workstate_id'];
        $service->taker_name = $data['taker_name'];
        $service->receive_time = $finalReceiveTime;
        $service->receiver_name = $data['receiver_name'];
        $service->take_time = $finalTakeTime;
        $service->finish_time = $finalFinishTime;
        $service->save();
    }


    // Store Data to `order_details` Table
    public function storeOrderDetails($req, $order, $countStock)
    {
        foreach ($req['request'] as $item) {
            $orderDetail = new OrderDetail;
            $orderDetail->outlet_id = $req->outlet_id;
            $orderDetail->order_id = $order->id;
            $orderDetail->product_id = $item['product_id'];
            $orderDetail->product_name = $item['product_name'];
            $orderDetail->quantity = $item['quantity'];
            $orderDetail->amount = $item['product_price'];
            $orderDetail->total_amount = $item['subtotal'];
            $orderDetail->save();
            if ($countStock) {
                $this->countStock($item);
            }
        }
    }


    // Store Data to `payments` Table
    public function storePayment($req, $order, $coupon, $paymentMethod)
    {
        $methodId = '1';
        $payment = new Payment;
        $payment->outlet_id = $req->outlet_id;
        $payment->order_id = $order->id;
        $payment->coupon_id = $coupon->id;
        $payment->customer_id = $req->customer_id;
        $payment->payment_code = $this->generateCode($req);
        $payment->payment_amount = $req->cash_payment_amount;
        if ($req->payment_method_id == '2') {
            $methodId = '2';
            $payment->bank_id = $req->bank_id;
            $payment->card_type = $req->card_type;
            $payment->card_number = $req->card_number;
            $payment->struct_edc = $req->struct_edc;
            $payment->payment_amount = $req->payment_amount;
        } else if ($req->payment_method_id == '3') {
            $methodId = $req->e_wallet_id;
            $payment->payment_amount = $req->payment_amount;
        }
        $payment->payment_method_id = $methodId;
        $payment->payment_method_name = $paymentMethod->name;
        $payment->customer_name = $req->customer_name;
        $payment->total_amount = $req->total;
        $payment->coupon_amount = $req->coupon_amount;
        $payment->change_amount = $req->change_amount;
        $payment->save();
    }


    // Checkout Order
    public function checkout(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $coupon = Coupon::whereId($req->coupon_id)->first();
            $paymentMethod = PaymentMethod::whereId($req->payment_method_id)->first();
            $workstate = Workstate::whereId(2)->first();

            // Query Insert Data To `orders` Table
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->order_type_id = $req->order_type_id;

            $order->code = Str::random(6);
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $coupon->name;
            $order->coupon_amount = $req->coupon_amount;
            $order->workstate_name = $workstate->name;
            $order->order_type_name = $req->order_type_name;
            $order->order_type_description = $req->order_type_description;

            $order->description = '';
            $order->save();

            // Query Insert Data To `payments` Table
            $this->storePayment($req, $order, $coupon, $paymentMethod);

            // Query Insert Data To `order_deliveries` Table
            if ($req->order_type_id == '3') {
                $this->storeOrderDelivery($req, $req->order_delivery, $order->id);
            } else if ($req->order_type_id == '5') {  // Query Insert Data To `order_services` Table
                $this->storeOrderService($req, $req->order_service, $order->id);
            }

            // Query Insert Data To `order_details` Table
            $this->storeOrderDetails($req, $order, true);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Transaksi Berhasil',
                'outletName' => $order->outlet->name,
                'outletAddress' => $order->outlet->address,
                'structDate' => $order->payment->created_at,
                'structNumber' => $order->payment->payment_code,
                'changeAmount' => $order->payment->change_amount,
                'paymentAmount' => $order->payment->payment_amount,
                'voucherName' => $order->coupon_name,
                'paymentMethodName' => $order->payment->payment_method_name,
                'totalAfterDiscount' => ($order->payment->total_amount - $order->payment->coupon_amount)
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Checkout Previously Saved Order 
    public function checkoutSavedOrder(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $coupon = Coupon::whereId($req->coupon_id)->first();
            $paymentMethod = PaymentMethod::whereId($req->payment_method_id)->first();
            $workstate = Workstate::whereId(3)->first();
            $companyName = Outlet::whereId($req->outlet_id)->first()->company->name;

            // Query Update Data To `orders` Table
            $order = Order::findOrFail($req->orderId);
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->company_name = $companyName;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->is_delivery = $req->is_delivery;
            $order->description = '';
            $order->save();

            // Query Insert Data To `payments` Table
            $this->storePayment($req, $order, $coupon, $paymentMethod);

            // Query Insert Data To `order_deliveries` Table
            if ($req->is_delivery == '1') {
                $this->storeOrderDelivery($req, $req->order_delivery, $req->orderId);
            }

            // Delete Old `order_details` Data
            OrderDetail::where('order_id', $req->order_id)->delete();

            // Query Insert Data To `order_details` Table
            $this->storeOrderDetails($req, $order, false);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $req->orderId
            ]);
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

            $coupon = Coupon::whereId($req->coupon_id)->first();
            $companyName = Outlet::whereId($req->outlet_id)->first()->company->name;
            $workstate = Workstate::whereId(1)->first();

            // Query Insert Data To `orders` Table
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->code = Str::random(6);
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->company_name = $companyName;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $coupon->name;
            $order->coupon_amount = $req->coupon_amount;
            $order->workstate_name = $workstate-> name;
            $order->is_delivery = $req->is_delivery;
            $order->description = '';
            $order->save();

            // Query Insert Data To `order_deliveries` Table
            if ($req->is_delivery == '1') {
                $this->storeOrderDelivery($req, $req->order_delivery, $order->id);
            }

            // Query Insert Data To `order_details` Table
            $this->storeOrderDetails($req, $order, true);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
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
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $coupon = Coupon::whereId(1)->first();
            $workstate = Workstate::whereId(1)->first();
            $companyName = Outlet::whereId($req->outlet_id)->first()->company->name;

            // Query Update Data To `orders` Table
            $order = Order::findOrFail($req->order_id);
            $order->outlet_id = $req->outlet_id;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_id = $req->customer_id;
            $order->coupon_id = $coupon->id;
            $order->workstate_id = $workstate->id;
            $order->transaction_date = date("Y-m-d H:i:s");
            $order->company_name = $companyName;
            $order->customer_type_name = $req->customer_type_name;
            $order->customer_name = $req->customer_name;
            $order->coupon_name = $coupon->name;
            $order->workstate_name = $workstate->name;
            $order->is_delivery = $req->is_delivery;
            $order->description = '';
            $order->save();

            // Delete Old `order_details` Data
            OrderDetail::where('order_id', $req->order_id)->delete();

            // Query Insert Data To `order_details` Table
            foreach ($req['request'] as $item) {
                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $item['product_id'];
                $orderDetail->product_name = $item['product_name'];
                $orderDetail->quantity = $item['quantity'];
                $orderDetail->amount = $item['product_price'];
                $orderDetail->total_amount = $item['subtotal'];
                $orderDetail->save();
            }

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $order->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}