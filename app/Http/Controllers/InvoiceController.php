<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Helpers\Constant;
use App\Helpers\StockJournalHelper;
use App\Http\Requests\InvoiceCheckoutRequest;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Workstate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class InvoiceController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = Invoice::where('outlet_id', $req->outlet_id);
        // filter invoice_number
        if ($req->has('search') && $req->search != '') {
            $data = $data->where('invoice_number', 'like', "%$req->search%");
        }
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->whereBetween('invoice_date', [$req->startDate, $req->endDate]);
        }
        return DataTables::eloquent($data->orderBy('created_at', 'DESC'))
            ->addIndexColumn()
            ->editColumn('invoice_date', function ($data) {
                return date('d-m-Y', strtotime($data->invoice_date));
            })
            ->editColumn('due_date', function ($data) {
                if ($data->due_date != null) {
                    return date('d-m-Y', strtotime($data->due_date));
                }
                return '-';
            })
            ->addColumn('status_name', function ($data) {
                if ($data->status == Constant::$INVOICE_PAID) {
                    return 'Lunas';
                } else if ($data->status == Constant::$INVOICE_UNPAID) {
                    return 'Belum lunas';
                } else if ($data->status == Constant::$INVOICE_VOID) {
                    return 'Batal';
                }
            })
            ->editColumn('delivery_status', function ($data) {
                if ($data->delivery_status == Constant::$INVOICE_SENT) {
                    return 'Terkirim';
                } else if ($data->delivery_status == Constant::$INVOICE_NOT_SENT) {
                    return 'Belum Dikirim';
                }
            })
            ->editColumn('total_amount', function ($data) {
                return number_format($data->total_amount, 0, '.', '.');
            })
            ->orderColumn('invoice_number', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('invoice_number', $order);
            })
            ->orderColumn('invoice_date', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('invoice_date', $order);
            })
            ->orderColumn('due_date', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('due_date', $order);
            })
            ->orderColumn('total_amount', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('total_amount', $order);
            })
            ->orderColumn('status_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('status', $order);
            })
            ->orderColumn('delivery_status', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('delivery_status', $order);
            })
            ->make(true);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = Invoice::with('order')->find($id);
        if (!$data)
            return response()->make('', 204);
        if ($data->status == Constant::$INVOICE_UNPAID) $data->status = 'Belum Lunas';
        else if ($data->status == Constant::$INVOICE_PAID) $data->status = 'Lunas';
        else if ($data->status == Constant::$INVOICE_VOID) $data->status = 'Batal';
        return response()->json($data, 200);
    }

    // get detailed data
    public function getDetailedData(Request $req, $id)
    {
        $data = Invoice::with('order.orderDetails')->with('order.orderDetails.product')->find($id);
        if (!$data)
            return response()->make('', 204);
        $data->status = $data->status == Constant::$INVOICE_UNPAID ? 'Belum lunas' : 'Lunas';
        $data->outlet_address = $data->outlet->address ?? '';
        $data->outlet_image = $data->outlet->image ?? '';
        return response()->json($data, 200);
    }

    // generate number
    public function generateNumber(Request $req)
    {
        $number = CashierHelper::generateInvoiceCode($req, 'INV');
        return response()->json(['number' => $number]);
    }

    // store
    public function store(InvoiceRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $invoice = new Invoice;
            $invoice->outlet_id = $req->outlet_id;
            $invoice->order_id = $req->order_id;
            $invoice->invoice_number = $req->invoice_number;
            $invoice->invoice_date = $req->invoice_date;
            if ($req->has('due_date') && $req->due_date != '')
                $invoice->due_date = $req->due_date;
            $invoice->total_amount = str_replace('.', '', $req->total);
            $invoice->notes = $req->has('notes') ? $req->notes : '';
            $invoice->status = Constant::$INVOICE_UNPAID;
            $invoice->delivery_status = Constant::$INVOICE_NOT_SENT;
            $invoice->save();
            // count product stock
            $orderDetails = OrderDetail::where('order_id', $invoice->order_id)->get();
            foreach ($orderDetails as $value) {
                $item = [
                    'is_bundle' => $value->product->is_bundle,
                    'product_id' => $value->product_id,
                    'quantity' => $value->quantity
                ];
                if ($value->product->maintain_stock == 1) {
                    CashierHelper::countStock($item);
                    StockJournalHelper::storeFromOrderDetail($value, $invoice->invoice_date);
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Membuat Invoice!',
                'id' => $invoice->id
            ], 200);
        });
    }

    // update
    public function update(InvoiceRequest $req, $id)
    {
        $invoice = Invoice::find($id);
        if (!$invoice)
            return response()->make('', 204);
        $invoice->invoice_date = $req->invoice_date;
        if ($req->has('due_date') && $req->due_date != '') {
            $invoice->due_date = $req->due_date;
        }
        $invoice->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Invoice!',
            'id' => $invoice->id
        ], 200);
    }

    // void
    public function void(Request $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            // void invoice
            $invoice = Invoice::find($id);
            $invoice->status = Constant::$INVOICE_VOID;
            $invoice->save();
            // void order
            $order = Order::find($invoice->order_id);
            if ($order) {
                $order->workstate_id = 15;
                $order->workstate_name = 'Batal';
                $order->save();
            }            
            // restore stock
            $orderDetails = OrderDetail::where('order_id', $invoice->order_id)->get();
            foreach ($orderDetails as $value) {
                if ($value->product->maintain_stock == 1) {
                    CashierHelper::restoreStock($value);
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Invoice!',
                'id' => $invoice->id
            ], 200);
        });
    }

    // checkout
    public function checkout(InvoiceCheckoutRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            $workstate = Workstate::find(2);
            $paymentMethod = PaymentMethod::find($req->payment_method_id);
            // store payment
            $payment = new Payment;
            $payment->outlet_id = $req->outlet_id;
            $payment->order_id = $req->order_id;
            $payment->coupon_id = 1;
            $payment->customer_id = $req->customer_id;
            $payment->payment_code = $req->code;
            $payment->payment_amount = $req->payment_amount;
            $payment->change_amount = 0;
            if ($req->payment_method_id == Constant::$PAYMENT_CASH) {
                $payment->change_amount = $req->change_amount;
                $payment->payment_method_id = 1;
            } else if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER) {
                $payment->payment_method_id = $req->bank_account;
                $payment->payment_amount = $req->final_amount;
            } else if ($req->payment_method_id == Constant::$PAYMENT_EDC) {
                $payment->bank_id = $req->bank_id;
                $payment->card_type = $req->card_type;
                $payment->card_number = $req->card_number;
                $payment->struct_edc = $req->struct_edc;
                $payment->payment_amount = $req->final_amount;
                $payment->payment_method_id = 2;
            } else if ($req->payment_method_id == Constant::$PAYMENT_EWALLET) {
                $payment->e_wallet_id = $req->e_wallet_id;
                $payment->payment_amount = $req->final_amount;
                $payment->payment_method_id = $req->e_wallet_id;
            } else if ($req->payment_method_id == Constant::$PAYMENT_OTHER) {
                $payment->payment_method_id = $req->other_payment_method;
                $payment->payment_amount = $req->final_amount;
            }
            $payment->payment_method_name = $paymentMethod->name;
            $payment->customer_name = $req->customer_name;
            $payment->total_amount = $req->total_amount;
            $payment->final_amount = $req->final_amount;
            $payment->coupon_amount = 0;
            $payment->total_promo_amount = 0;
            $payment->tax_amount = $req->tax_amount;
            $payment->description = $req->has('description') ? $req->description : '';
            $payment->save();
            // update invoice detail
            $invoice = Invoice::find($id);
            $invoice->status = Constant::$INVOICE_PAID;
            $invoice->save();
            // update sales order detail
            $order = Order::find($invoice->order_id);
            $order->workstate_id = $workstate->id;
            $order->workstate_name = $workstate->name;
            $order->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Pembayaran berhasil',
                'id' => $payment->id
            ]);
        });
    }
}
