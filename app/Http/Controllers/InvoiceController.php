<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Helpers\Constant;
use App\Models\Invoice;
use Illuminate\Http\Request;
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
            'due_date' => 'nullable|date',
            'total' => 'nullable',
        ], [
            'required' => ':attribute harus diisi',
            'exists' => 'data tidak valid',
            'date' => ':attribute harus berupa tanggal'
        ], [
            'order_id' => 'Sale order',
            'due_date' => 'Jatuh tempo',
            'invoice_date' => 'Tanggal invoice',
            'total' => 'Total',
        ]);
    }

    // index page datatable
    public function index(Request $req)
    {
        $data = Invoice::where('outlet_id', $req->outlet_id);
        // filter date
        if ($req->startDate && $req->endDate) {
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
            ->editColumn('status', function ($data) {
                if ($data->status == Constant::$INVOICE_PAID) {
                    return 'Lunas';
                } else if ($data->status == Constant::$INVOICE_UNPAID) {
                    return 'Belum lunas';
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
        $data = Invoice::find($id);
        $data->status = $data->status == Constant::$INVOICE_UNPAID ? 'Belum lunas' : 'Lunas';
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
    public function getPrintData(Request $req, $id)
    {
        $data = Invoice::with('order.orderDetails')->find($id);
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
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $invoice = new Invoice;
        $invoice->outlet_id = $req->outlet_id;
        $invoice->order_id = $req->order_id;
        $invoice->invoice_number = $req->invoice_number;
        $invoice->invoice_date = $req->invoice_date;
        if ($req->due_date != '') {
            $invoice->due_date = $req->due_date;
        }
        $invoice->total_amount = str_replace('.', '', $req->total);
        $invoice->status = Constant::$INVOICE_UNPAID;
        $invoice->delivery_status = Constant::$INVOICE_NOT_SENT;
        $invoice->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Membuat Invoice!',
            'id' => $invoice->id
        ], 200);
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
        } else {
            $invoice->due_date = null;
        }
        $invoice->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Invoice!',
            'id' => $invoice->id
        ], 200);
    }

}
