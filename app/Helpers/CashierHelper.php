<?php

namespace App\Helpers;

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
use App\Models\Invoice;
use App\Models\MarketingFeeHistory;
use App\Models\Membership;
use App\Models\OrderReservation;
use App\Models\PickupOrder;
use App\Models\Po;
use App\Models\Product;
use App\Models\ProductMaterialUnit;
use App\Models\ProductStockMovement;
use App\Models\ReferalCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;
use stdClass;

class CashierHelper
{
    // store order table
    public static function storeOrderTable($data, $orderId, $outletId, $purpose, $selfService = false)
    {
        if (Util::checkJSON($data))
            $data = json_decode($data, true);
        if ($data == "null" || empty($data)) {
            if (!$selfService)
                Order::findOrFail($orderId)->update(['order_type_name' => 'Transaksi Ditempat']);
            return;
        }
        if ($purpose == 'save' || $purpose == 'checkout') {
            // store table usage
            CashierHelper::storeTableUsage($data, $orderId, $purpose);
        } else {
            // delete previous table usage
            $orderTable = OrderTable::select('id', 'order_id', 'table_id')->where('order_id', $orderId);
            $tableIds = $orderTable->get()->pluck('table_id');
            if (count($tableIds) > 0)
                DB::table('tables')
                    ->whereIn('id', $tableIds)
                    ->update(['is_available' => 1]);
            $orderTable->delete();
            // store table usage
            CashierHelper::storeTableUsage($data, $orderId, $purpose);
        }
    }

    private static function storeTableUsage($data, $orderId, $purpose)
    {
        $data = collect($data);
        if ($purpose == 'save' || $purpose == 'update')
            Tables::whereIn('id', $data->pluck('table_id'))->update(['is_available' => 0]);
        $data = $data->transform(function ($item) use ($orderId) {
            $item['order_id'] = $orderId;
            $item['people_number'] = $item['capacity'];
            $item['created_at'] = Carbon::now();
            $item['updated_at'] = Carbon::now();
            return collect($item)
                ->forget('table_name')
                ->forget('max_capacity')
                ->forget('capacity');
        })->toArray();
        OrderTable::insert($data);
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
        if (array_key_exists('taker_name', $data))
            $service->taker_name = $data['taker_name'];
        $service->receiver_name = $data['customer_name'];
        if (array_key_exists('customer_phone', $data))
            $service->phone = $data['customer_phone'];
        if ($finalTakeTime != '-') $service->take_time = $finalTakeTime;
        if ($finalFinishTime != '-') $service->finish_time = $finalFinishTime;
        $service->workstate_name = $workstate->name;
        if (array_key_exists('description', $data))
            $service->description = $data['description'];
        $service->save();
        // create new customer based on inserted data
        if (array_key_exists('save_customer', $data) && isset($data['save_customer']) && $data['save_customer'] == 1)
            CustomerHelper::storeFromOrder($req, $data, $orderId, $purpose);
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
        if (array_key_exists('description', $data))
            $delivery->description = $data['description'];
        $delivery->save();
        // create new customer based on inserted data
        if (array_key_exists('save_customer', $data) && isset($data['save_customer']) && $data['save_customer'] == 1)
            CustomerHelper::storeFromOrder($req, $data, $orderId, $purpose);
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
        if (array_key_exists('customer_email', $data))
            $reservation->email = $data['customer_email'];
        if (array_key_exists('description', $data))
            $reservation->description = $data['description'];
        $reservation->save();
        // create new customer based on inserted data
        if (array_key_exists('save_customer', $data) && isset($data['save_customer']) && $data['save_customer'] == 1)
            CustomerHelper::storeFromOrder($req, $data, $orderId, $purpose);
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
            $compressedImg->orientate();
            $compressedImg->stream('jpg', 50);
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
        if (array_key_exists('description', $data))
            $pickup->description = $data['description'];
        $pickup->save();
        // create new customer based on inserted data
        if (array_key_exists('save_customer', $data) && isset($data['save_customer']) && $data['save_customer'] == 1)
            CustomerHelper::storeFromOrder($req, $data, $orderId, $isUpdate ? 'update' : '');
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
            $product = Product::with([
                'productXProductMaterials' => function ($q) {
                    $q->withTrashed()
                        ->with(['productMaterial.inventory', 'productMaterialUnit'])
                        ->orderBy('id', 'asc');
                },
                'mainProductMaterial'
            ])->find($item['product_id']);

            if (!$product) return;

            // Tentukan bahan yang akan dikurangi
            if ($product->is_retail == 1 || $product->is_automatic_stock == 1) {
                $datas = $product->productXProductMaterials;
            } else {
                $datas = collect([$product->mainProductMaterial])->filter();
            }

            $productMaterialIds = [];

            foreach ($datas as $data) {
                $requiredQty = ($data->quantity ?: 0) * $item['quantity'];
                $productMaterial = $data->productMaterial;
                if (!$productMaterial) continue;

                $inventoryQty = optional($productMaterial->inventory)->quantity ?? 0;

                // Ambil unit konversi
                $pmu = $data->productMaterialUnit;

                if ($pmu) {
                    // Konversi stok ke satuan resep (efektif)
                    $effectiveInventory = ($pmu->is_smaller == 1)
                        ? $inventoryQty * $pmu->conversion_value
                        : ($pmu->conversion_value != 0 ? $inventoryQty / $pmu->conversion_value : 0);

                    // Hitung stok yang sudah dialokasikan (produk manual)
                    $allocatedManual = ProductStockMovement::where('product_id', $productMaterial->id)
                        ->where('type', 'consume_material')
                        ->whereHas('product',   function ($q) {
                            $q->where('is_automatic_stock', 0);
                        })
                        ->sum('quantity');

                    // Hitung stok yang sudah dialokasikan (produk otomatis lain)
                    $allocatedAuto = ProductStockMovement::where('product_id', $productMaterial->id)
                        ->where('type', 'consume_material')
                        ->whereHas('product',   function ($q) use ($product) {
                            $q->where('is_automatic_stock', 1)
                                ->where('id', '!=', $product->id);
                        })
                        ->sum('quantity');

                    $totalAllocated = $allocatedManual + $allocatedAuto;

                    $effectiveQty = max($effectiveInventory - $totalAllocated, 0);

                    // Hitung berapa stok dasar yang perlu dikurangi
                    $requiredBaseQty = ($pmu->is_smaller == 1)
                        ? $requiredQty / $pmu->conversion_value
                        : $requiredQty * $pmu->conversion_value;

                    $newStock = max($inventoryQty - $requiredBaseQty, 0);

                    if ($product->maintain_stock == 1) {
                        $productMaterial->inventory()->update(['quantity' => $newStock]);
                    }

                    // Update converted stock
                    $convertedQty = ($pmu->is_smaller == 1)
                        ? $newStock * $pmu->conversion_value
                        : ($pmu->conversion_value != 0 ? $newStock / $pmu->conversion_value : 0);
                    $pmu->update(['converted_stock' => $convertedQty]);
                } else {
                    // Tanpa unit konversi
                    $newStock = max($inventoryQty - $requiredQty, 0);
                    if ($product->maintain_stock == 1) {
                        $productMaterial->inventory()->update(['quantity' => $newStock]);
                    }
                }

                // if ($product->outlet_id == 4010) {
                //     \Log::info("Stock_debug", ['outlet_id' => $product->outlet_id, 'product_id' => $product->id, 'product_material_id' => $productMaterial->id, 'required_qty' => $requiredQty, 'inventory_qty' => $inventoryQty, 'new_stock' => $newStock, 'pmu' => $pmu]);
                // } else if ($productMaterial->id == 250703) {
                //     \Log::info("Stock_debug_250703", ['outlet_id' => $product->outlet_id, 'product_id' => $product->id, 'product_material_id' => $productMaterial->id, 'required_qty' => $requiredQty, 'inventory_qty' => $inventoryQty, 'new_stock' => $newStock, 'pmu' => $pmu]);
                // } else if ($productMaterial->id == 262629) {
                //     \Log::info("Stock_debug_250703", ['outlet_id' => $product->outlet_id, 'product_id' => $product->id, 'product_material_id' => $productMaterial->id, 'required_qty' => $requiredQty, 'inventory_qty' => $inventoryQty, 'new_stock' => $newStock, 'pmu' => $pmu]);
                // } else if ($productMaterial->id == 250655) {
                //     \Log::info("Stock_debug_250703", ['outlet_id' => $product->outlet_id, 'product_id' => $product->id, 'product_material_id' => $productMaterial->id, 'required_qty' => $requiredQty, 'inventory_qty' => $inventoryQty, 'new_stock' => $newStock, 'pmu' => $pmu]);
                // }

                $productMaterialIds[] = $productMaterial->id;
            }

            // Update semua converted_stock
            foreach (array_unique($productMaterialIds) as $pmid) {
                UomConversionHelper::updateConvertedStock($pmid);
            }
        } elseif ($item['is_bundle'] == 1) {
            $product = Product::find($item['product_id']);
            foreach ($product->parentProductBundle as $bundle) {
                foreach ($bundle->contentProduct->productXProductMaterials ?? [] as $data) {
                    $inventoryQty = optional($data->productMaterial->inventory)->quantity ?? 0;
                    $pmu = $data->productMaterialUnit;

                    $requiredQty = ($data->quantity * $bundle->quantity) * $item['quantity'];

                    if ($pmu) {
                        $requiredBaseQty = ($pmu->is_smaller == 1)
                            ? $requiredQty / $pmu->conversion_value
                            : $requiredQty * $pmu->conversion_value;

                        $newStock = max($inventoryQty - $requiredBaseQty, 0);

                        if ($data->product->maintain_stock == 1) {
                            $data->productMaterial->inventory()->update(['quantity' => $newStock]);
                        }

                        $convertedQty = ($pmu->is_smaller == 1)
                            ? $newStock * $pmu->conversion_value
                            : ($pmu->conversion_value != 0 ? $newStock / $pmu->conversion_value : 0);

                        $pmu->update(['converted_stock' => $convertedQty]);
                    } else {
                        $newStock = max($inventoryQty - $requiredQty, 0);
                        if ($data->product->maintain_stock == 1) {
                            $data->productMaterial->inventory()->update(['quantity' => $newStock]);
                        }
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
        if (Util::checkJSON($request))
            $request = json_decode($request, true);
        $countStock = null;
        $sumQuantity = 1;

        foreach ($request as $item) {
            if ($item['quantity'] != 0) {
                $base_price     = $item['product_price'];
                $defaultAmount = $item['default_price'];
                $qty           = $item['quantity'];
                $additional_total = 0;

                $default_amount = $item['default_price'];
                $product_price = $item['product_price'];
                $subtotal = $item['subtotal'];
                $subtotal_after_quote = $item['subtotal_after_quote'];
                $product_variances = [];

                if (isset($item['product_variances']) && $item['product_variances'] != null && $item['product_variances'] != '') {
                    if (is_string($item['product_variances'])) {
                        $product_variances = json_decode($item['product_variances'], true);
                    } else {
                        $product_variances = $item['product_variances'];
                    }
                    $base_price = $item['base_price'];
                    $defaultAmount = $item['base_price'];

                    foreach ($product_variances as $v) {
                        $additional_total += $v['additional_price'];
                    }
                }

                $final_price = $base_price + $additional_total;
                $subtotal = $final_price * $qty;
                if ($item['is_quote'] == 0) {
                    $subtotal_after_quote = $subtotal - ($item['product_promo'] * $qty);
                }

                $product_price  = $final_price;
                $default_amount = $defaultAmount + $additional_total;

                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_status_id = 1;
                $orderDetail->base_amount = $item['base_price'] ?? 0;
                if ($item['is_quote'] == 0)
                    $orderDetail->promo_id = $item['promo_id'] ?? 0;
                $orderDetail->product_id = $item['product_id'];
                // $orderDetail->product_variance_id = $item['product_varian_id'];
                $orderDetail->product_variance_id = -1;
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
                $orderDetail->amount = $product_price;
                $orderDetail->default_amount = $default_amount;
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
                $orderDetail->total_amount = $subtotal;
                $taxAmount = 0;
                $quotedTaxAmount = 0;
                if ($order->tax_amount != 0) {
                    $taxAmount = ($req->tax_percentage / 100) * ($orderDetail->total_amount - ($orderDetail->promo_amount * $orderDetail->quantity));
                    $quotedTaxAmount = ($req->tax_percentage / 100) * ($subtotal_after_quote);
                    if ($item['is_quote'] == 0)
                        $orderDetail->tax_amount = $taxAmount;
                    else
                        $orderDetail->tax_amount = $quotedTaxAmount;
                } else {
                    $orderDetail->tax_amount = $order->tax_amount;
                }
                // set referal discount amount
                $totalAmountWithoutPromoAmount = ($order->total_amount - $order->total_promo_amount + $order->tax_amount);
                $referalPercentage = 0;
                if ($totalAmountWithoutPromoAmount > 0)
                    $referalPercentage = $order->referal_discount_amount / $totalAmountWithoutPromoAmount;
                $orderDetail->referal_discount_amount = round($referalPercentage * ($orderDetail->total_amount + $orderDetail->tax_amount - ($orderDetail->promo_amount * $orderDetail->quantity)));
                // set coupon amount
                $couponAmount = 0;
                $totalCouponAmount = $order->coupon_amount;
                if ($order->coupon_id != null && $order->coupon_id != 1 && $totalCouponAmount > 0 && $totalAmountWithoutPromoAmount > 0) {
                    $couponPercentage = $totalCouponAmount / $totalAmountWithoutPromoAmount;
                    $couponAmount = round(($orderDetail->total_amount - ($orderDetail->promo_amount * $orderDetail->quantity) + $orderDetail->tax_amount) * $couponPercentage);
                }
                if ($couponAmount > 0)
                    $orderDetail->coupon_amount = $couponAmount;
                else
                    $orderDetail->coupon_amount = $orderDetail->referal_discount_amount;
                // set membership discount
                $membershipPercentage = 0;
                if ($totalAmountWithoutPromoAmount > 0)
                    $membershipPercentage = $order->membership_discount_amount / $totalAmountWithoutPromoAmount;
                $membershipAmount = round(($orderDetail->total_amount - ($orderDetail->promo_amount * $orderDetail->quantity) + $orderDetail->tax_amount) * $membershipPercentage);
                $orderDetail->membership_discount_amount = $membershipAmount;
                // set other data
                $orderDetail->allow_quote_price = array_key_exists('allow_quote_price', $item) ? $item['allow_quote_price'] : 0;
                $orderDetail->allow_quote_quantity = array_key_exists('allow_quote_quantity', $item) ? $item['allow_quote_quantity'] : 0;
                $orderDetail->final_amount = ($orderDetail->total_amount - $orderDetail->coupon_amount - $orderDetail->membership_discount_amount - ($orderDetail->promo_amount * $orderDetail->quantity) + $taxAmount);
                $orderDetail->final_amount_after_quote = $item['subtotal_after_quote'] - $membershipAmount - $orderDetail->coupon_amount + $quotedTaxAmount;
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

                $dataMultiVariance = [];
                foreach ($product_variances as $variance) {
                    $dataMultiVariance[] = [
                        "order_detail_id" => $orderDetail->id,
                        "product_id" => $item['product_id'],
                        "product_variance_id" => $variance['product_variance_id'],
                        "additional_price" => $variance['additional_price']
                    ];
                }
                MultiVarianceHelper::insertOrderDetailXProductVarianceMultiple($dataMultiVariance);

                // employee commission (if enabled)
                if ($orderDetail->is_employee_commission == 1 && $purpose == 'checkout') {
                    EmployeeCommissionHelper::storeFromOrder($order, $orderDetail);
                }
                $sumQuantity += $item['quantity'];
                $item['manage_stock'] == 1 ? $countStock = true : $countStock = false;
                if ($purpose == 'checkout') {
                    if ($countStock) {
                        CashierHelper::countStock($item);

                        StockJournalHelper::storeFromOrderDetail($orderDetail, $order->transaction_date);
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
            $cardType = null;
            if ($req->card_type == 1)
                $cardType = 'Kartu kredit';
            if ($req->card_type == 2)
                $cardType = 'Kartu debit';
            $payment->card_type = $cardType;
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
        $saldoBefore = MarketingFeeHistory::where('outlet_id', $order->outlet_id)->where('marketing_partner_id', $referalCode->marketing_partner_id)->orderBy('id', 'DESC')->first()->saldo ?? 0;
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
