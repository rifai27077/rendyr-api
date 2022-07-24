<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Helpers\Constant;
use App\Helpers\StockJournalHelper;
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

    // validation
    public function validation(Request $req)
    {
        return $validator = Validator::make($req->all(), [
            'order_id' => 'nullable|exists:orders,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after:invoice_date',
            'total' => 'nullable',
        ], [
            'required' => ':attribute harus diisi',
            'exists' => 'data tidak valid',
            'date' => ':attribute harus berupa tanggal',
            'after' => ':attribute harus sesudah tanggal invoice'
        ], [
            'order_id' => 'Sale order',
            'due_date' => 'Jatuh tempo',
            'invoice_date' => 'Tanggal invoice',
            'total' => 'Total',
        ]);
    }

    // checkout validation
    public function checkoutValidation(Request $req)
    {
        $rules = [];
        if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER) {
            $rules['bank_account'] = 'required|exists:\App\Models\PaymentMethod,id';
        } else if ($req->payment_method_id == Constant::$PAYMENT_EDC) {
            $rules['bank_id'] = 'required|exists:\App\Models\Bank,id';
            $rules['struct_edc'] = 'required';
            $rules['card_type'] = 'required';
            $rules['card_number'] = 'required|numeric';
        } else if ($req->payment_method_id == Constant::$PAYMENT_EWALLET) {
            $rules['e_wallet_id'] = 'required';
        } else if ($req->payment_method_id == Constant::$PAYMENT_TRANSFER) {
            $rules['other_payment_method'] = 'required';
        }
        return Validator::make($req->all(), $rules, [
            'required' => ':attribute harus diisi',
            'exists' => ':attribute tidak valid',
            'numeric' => ':attribute harus berupa angka',
        ], [
            'bank_id' => 'Bank',
            'bank_account' => 'Rekening',
            'e_wallet_id' => 'E-wallet',
            'struct_edc' => 'No struk',
            'card_type' => 'Jenis kartu',
            'card_number' => 'No kartu',
            'other_payment_method' => 'Metode pembayaran'
        ]);
    }

    // index page datatable
    public function index(Request $req)
    {
        $data = Invoice::where('outlet_id', $req->outlet_id);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data->whereBetween('invoice_date', [$req->startDate, $req->endDate]);
        }
        return DataTables::of($data->orderBy('created_at', 'DESC')->get())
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
            ->make(true);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = Invoice::with('order')->find($id);
        if ($data->status == Constant::$INVOICE_UNPAID) $data->status = 'Belum Lunas';
        else if ($data->status == Constant::$INVOICE_PAID) $data->status = 'Lunas';
        else if ($data->status == Constant::$INVOICE_VOID) $data->status = 'Batal';
        if (!$data) {
            // data not found response
            return response()->json([
                'title' => 'not found',
                'message' => 'data tidak ditemukan',
                'id' => $id
            ], 204);
        }
        return response()->json($data, 200);
    }

    // get print data
    public function getDetailedData(Request $req, $id)
    {
        $data = Invoice::with('order.orderDetails')->with('order.orderDetails.product')->find($id);
        $data->status = $data->status == Constant::$INVOICE_UNPAID ? 'Belum lunas' : 'Lunas';
        if (!$data) {
            // data not found response
            return response()->json([
                'title' => 'not found',
                'message' => 'data tidak ditemukan',
                'id' => $id
            ], 204);
        }
        $data->outlet_address = $data->outlet->address ?? '';
        $data->outlet_image = $data->outlet->image ?? '';
        return response()->json($data, 200);
    }

    // generate number
    public function generateNumber(Request $req)
    {
        $number = CashierHelper::generateInvoiceCode($req, 'INV');
        return response()->json([
            'number' => $number
        ], 200);
    }

    // store
    public function store(Request $req)
    {
        // validate form
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        return DB::transaction(function () use ($req) {
            $invoice = new Invoice;
            $invoice->outlet_id = $req->outlet_id;
            $invoice->order_id = $req->order_id;
            $invoice->invoice_number = $req->invoice_number;
            $invoice->invoice_date = $req->invoice_date;
            if ($req->due_date != '') {
                $invoice->due_date = $req->due_date;
            }
            $invoice->total_amount = str_replace('.', '', $req->total);
            $invoice->notes = $req->notes;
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
                    StockJournalHelper::storeFromOrderDetail($value);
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
    public function update(Request $req, $id)
    {
        // validate form
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $invoice = Invoice::find($id);
        if (!$invoice) {
            // data not found response
            return response()->json([
                'title' => 'not found',
                'message' => 'data tidak ditemukan',
                'id' => $id
            ], 204);
        }
        $invoice->invoice_date = $req->invoice_date;
        if ($req->due_date != '') {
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
            $order->workstate_id = 15;
            $order->workstate_name = 'Batal';
            $order->save();

            // void quotation (if any)
            // TODO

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
    public function checkout(Request $req, $id)
    {
        // validate form
        $validator = $this->checkoutValidation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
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
