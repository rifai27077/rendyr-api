<?php

namespace App\Http\Controllers;

use App\Exports\OrderDetailsExport;
use App\Helpers\CashierHelper;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ProductXProductMaterial;
use App\Models\Quotation;
use App\Models\Workstate;
use App\Helpers\ProductHelper;
use App\Http\Requests\OrderTransactionRequest;
use App\Models\PaymentMethod;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class OrderTransactionController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = Order::with('customer')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter source
        if ($req->has('sourceInput') && $req->sourceInput != '') {
            if ($req->sourceInput == 1)
                $data = $data->where('source_input', 1);
            else
                $data = $data->whereNull('source_input');
        }
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->whereBetween('transaction_date', [$req->startDate, $req->endDate]);
        }
        return DataTables::eloquent($data
            ->orderBy('workstate_id', 'ASC')
            ->orderBy('created_at', 'DESC'))
            ->addIndexColumn()
            ->editColumn('transaction_date', function ($data) {
                return date('d-m-Y H:i', strtotime($data->transaction_date));
            })
            ->editColumn('total_amount', function ($data) {
                return number_format($data->total_amount, 0, null, '.');
            })
            ->editColumn('final_amount', function ($data) {
                return number_format($data->final_amount, 0, null, '.');
            })
            ->editColumn('tax_amount', function ($data) {
                return number_format($data->tax_amount, 0, null, '.');
            })
            ->addColumn('source_name', function ($data) {
                return $data->source_input != null ? 'Back office' : 'Kasir';
            })
            ->addColumn('has_invoice', function ($data) {
                return $data->invoice;
            })
            ->orderColumn('transaction_date', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('transaction_date', $order);
            })
            ->orderColumn('code', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('code', $order);
            })
            ->orderColumn('customer_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('customer_name', $order);
            })
            ->orderColumn('final_amount', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('final_amount', $order);
            })
            ->orderColumn('source_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('source_input', $order);
            })
            ->orderColumn('workstate_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('workstate_name', $order);
            })
            ->make(true);
    }

    public function export($startDate, $endDate, Request $req)
    {
        $fileName = "kasair-sales-order-" . Carbon::now()->format('d-m-Y') . ".xlsx";
        return Excel::download(new OrderDetailsExport($startDate, $endDate, $req->outlet_id), $fileName);
    }

    // generate number
    public function generateNumber(Request $req)
    {
        $number = CashierHelper::generateSaleOrderCode($req);
        return response()->json(['number' => $number], 200);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = Order::with(
            'orderDetails',
            'user',
            'orderDetails.product',
            'quotation:id,code',
            'invoices',
            'customer:id,address'
        )
            ->whereNotNull('source_input')
            ->find($id);
        if (!$data)
            return response()->make('', 204);
        $data->orderDetails->transform(function ($item) {
            $item->stock = ProductHelper::getStock($item->product);
            $item->insufficient_stock = false;
            if (is_numeric($item->stock) && $item->product->maintain_stock == 1 && $item->quantity > $item->stock) {
                $item->insufficient_stock = true;
            }
            return $item;
        });
        return response()->json($data, 200);
    }

    // store
    public function store(OrderTransactionRequest $req)
    {
        // operation
        return DB::transaction(function () use ($req) {
            $workstate = Workstate::whereId(1)->first();
            $order = new Order;
            $order->outlet_id = $req->outlet_id;
            $order->quotation_id = $req->quotation_id == '' ? null : $req->quotation_id;
            $order->workstate_id = 1;
            $order->workstate_name = $workstate->name ?? '';
            $order->user_id = $req->user_id;
            $order->user_name = $req->user_name;
            $order->order_type_id = 1;
            $order->order_type_name = "";
            $order->coupon_id = 1;
            $order->coupon_name = "";
            $order->customer_id = $req->customer_id;
            $order->customer_name = $req->customer_name;
            $order->customer_address = $req->address;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_type_name = $req->customer_type_name;
            $order->code = $req->sale_order_number;
            $order->transaction_date = $req->transaction_date;
            $order->due_date = $req->due_date;
            $order->source_input = 1;
            $order->total_amount = $req->total_amount;
            $order->surcharge_name = $req->surcharge_name ?? '';
            $order->surcharge_amount = $req->surcharge == '' ? 0 : str_replace('.', '', $req->surcharge);
            $order->tax_amount = $req->tax_amount;
            $order->tax_percentage = $req->tax_amount != 0 ? $req->tax_percentage : 0;
            $order->shipping_fee = $req->shipping_fee == '' ? 0 : str_replace('.', '', $req->shipping_fee);
            $order->total_discount_amount = $req->total_discount_amount;
            $order->final_amount = $req->final_amount;
            $order->final_amount_after_quote = $order->final_amount;
            $order->total_promo_amount = 0;
            $order->membership_discount_amount = 0;
            $order->order_type_description = "";
            $order->description = $req->has('description') ? $req->description : '';
            if ($req->payment_method == 2) {
                $order->payment_method_id = $req->payment_method_id;
                $accountName = PaymentMethod::find($order->payment_method_id);
                if ($accountName) {
                    $order->payment_method_name = $accountName->name;
                } else {
                    $order->payment_method_name = "Cash";
                }
            }
            $order->save();
            // change quotation status
            if ($order->quotation_id != null) {
                $quotation = Quotation::find($order->quotation_id);
                if ($quotation) {
                    $quotation->status_id = 2;
                    $quotation->save();
                }
            }
            // insert order details
            foreach (json_decode($req->items) as $item) {
                // new order details
                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_status_id = 1;
                $orderDetail->promo_id = 1;
                $orderDetail->product_id = $item->product_id;
                $orderDetail->product_variance_id = $item->product_variant_id ?? 0;
                $orderDetail->product_variance_amount = $item->product_variant_price;
                $orderDetail->product_name = trim($item->product_name);
                $orderDetail->amount = str_replace('.', '', $item->product_price);
                $orderDetail->default_amount = $orderDetail->amount;
                $orderDetail->quantity = $item->quantity;
                $unitAmount = 0;
                $productXProductMaterials = ProductXProductMaterial::where('product_id', $item->product_id)->get();
                foreach ($productXProductMaterials as $key => $material) {
                    $unitAmount += $material->total_unit_price * $item->quantity;
                }
                $orderDetail->unit_amount = $unitAmount;
                $orderDetail->promo_amount = 0;
                $orderDetail->total_amount = str_replace('.', '', $item->subtotal);
                $orderDetail->coupon_amount = 0;
                $taxPercentage = 0;
                if ($order->total_amount > 0) {
                    $taxPercentage = $order->tax_amount / $order->total_amount;
                }
                $orderDetail->tax_amount = $orderDetail->total_amount * $taxPercentage;
                $orderDetail->final_amount = ($orderDetail->total_amount + $orderDetail->tax_amount - $orderDetail->coupon_amount - ($orderDetail->promo_amount * $orderDetail->quantity));
                $orderDetail->final_amount_after_quote = $orderDetail->final_amount;
                $orderDetail->discount_amount = $item->discount_amount;
                $orderDetail->discount_percentage = $item->discount_percentage;
                $orderDetail->item_notes = "";
                $orderDetail->save();
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Data!',
                'id' => $order->id
            ], 200);
        });
    }

    // update
    public function update(OrderTransactionRequest $req, $id)
    {
        // operation
        return DB::transaction(function () use ($req, $id) {
            $order = Order::find($id);
            if (!$order)
                return response()->make('', 204);
            $order->quotation_id = $req->quotation_id == '' ? null : $req->quotation_id;
            $order->customer_id = $req->customer_id;
            $order->user_id = $req->user_id;
            $order->user_name = $req->user_name;
            $order->customer_name = $req->customer_name;
            $order->customer_address = $req->address;
            $order->customer_type_id = $req->customer_type_id;
            $order->customer_type_name = $req->customer_type_name;
            $order->total_amount = $req->total_amount;
            $order->surcharge_name = $req->surcharge_name ?? '';
            $order->surcharge_amount = $req->surcharge == '' ? 0 : str_replace('.', '', $req->surcharge);
            $order->tax_amount = $req->tax_amount;
            $order->tax_percentage = $req->tax_amount != 0 ? $req->tax_percentage : 0;
            $order->shipping_fee = $req->shipping_fee == '' ? 0 : str_replace('.', '', $req->shipping_fee);
            $order->total_discount_amount = $req->total_discount_amount;
            $order->final_amount = $req->final_amount;
            $order->final_amount_after_quote = $req->final_amount;
            $order->transaction_date = $req->transaction_date;
            $order->due_date = $req->due_date;
            $order->description = $req->has('description') ? $req->description : '';
            if ($req->payment_method == 2) {
                $order->payment_method_id = $req->payment_method_id;
                $accountName = PaymentMethod::find($order->payment_method_id);
                if ($accountName) {
                    $order->payment_method_name = $accountName->name;
                } else {
                    $order->payment_method_name = "Cash";
                }
            } else {
                $order->payment_method_id = null;
            }
            $order->save();
            // refert back quotation status
            if ($order->quotation_id == null) {
                $quotation = Quotation::find($order->quotation_id);
                if ($quotation) {
                    $quotation->status_id = 0;
                    $quotation->save();
                }
            }
            // delete old order_details
            OrderDetail::where('order_id', $id)->forceDelete();
            // new order details
            foreach (json_decode($req->items) as $item) {
                $orderDetail = new OrderDetail;
                $orderDetail->outlet_id = $req->outlet_id;
                $orderDetail->order_id = $order->id;
                $orderDetail->product_status_id = 1;
                $orderDetail->promo_id = 1;
                $orderDetail->product_id = $item->product_id;
                $orderDetail->product_variance_id = $item->product_variant_id ?? 0;
                $orderDetail->product_variance_amount = $item->product_variant_price;
                $orderDetail->product_name = trim($item->product_name);
                $orderDetail->amount = str_replace('.', '', $item->product_price);
                $orderDetail->default_amount = $orderDetail->amount;
                $orderDetail->quantity = $item->quantity;
                $unitAmount = 0;
                $productXProductMaterials = ProductXProductMaterial::where('product_id', $item->product_id)->get();
                foreach ($productXProductMaterials as $key => $material) {
                    $unitAmount += $material->total_unit_price * $item->quantity;
                }
                $orderDetail->unit_amount = $unitAmount;
                $orderDetail->promo_amount = 0;
                $orderDetail->total_amount = str_replace('.', '', $item->subtotal);
                $orderDetail->coupon_amount = 0;
                $taxPercentage = 0;
                if ($order->total_amount > 0) {
                    $taxPercentage = $order->tax_amount / $order->total_amount;
                }
                $orderDetail->tax_amount = $orderDetail->total_amount * $taxPercentage;
                $orderDetail->final_amount = ($orderDetail->total_amount + $orderDetail->tax_amount - $orderDetail->coupon_amount - ($orderDetail->promo_amount * $orderDetail->quantity));
                $orderDetail->final_amount_after_quote = $orderDetail->final_amount;
                $orderDetail->discount_amount = $item->discount_amount;
                $orderDetail->discount_percentage = $item->discount_percentage;
                $orderDetail->item_notes = "";
                $orderDetail->save();
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $id
            ], 200);
        });
    }

    // void
    public function void(Request $req, $id)
    {
        $order = Order::find($id);
        if (!$order)
            return response()->make('', 204);
        $workstate = Workstate::find(15);
        $order->workstate_id = $workstate->id;
        $order->workstate_name = $workstate->name;
        $order->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Membatalkan Order!',
            'id' => $id
        ], 200);
    }
}
