<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Helpers\ProductHelper;
use App\Helpers\QuotationHelper;
use App\Models\CustomerType;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Models\PaymentMethod;
use App\Models\QuotationDetail;
use App\Rules\QuotationCode;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{

    // form validation
    public function validation(Request $req, $id = null)
    {
        $rules = [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'code' => ['nullable', new QuotationCode($req->outlet_id)],
            'customer_id' => 'required|exists:App\Models\Customer,id',
            'order_items' => 'required',
            'payment_method' => 'required',
            'payment_method_id' => 'nullable'
        ];
        $messages = [
            '*.required' => 'Kolom :attribute tidak boleh kosong',
        ];
        $attributes = [
            'outlet_id' => 'Outlet',
            'customer_id' => 'Pelanggan',
            'code' => 'No. Quotation',
            'order_items' => 'Item order',
            'payment_method' => 'Metode pembayaran',
            'payment_method_id' => 'Rekening Bank',
            'address' => 'Alamat Pelanggan'
        ];
        if ($req->payment_method == '2') {
            $rules['payment_method_id'] = 'required';
        }
        if ($id) {
            $rules['code'] = 'nullable|unique:quotations,code,' . $id . ',id,outlet_id,' . $req->outlet_id .  ',deleted_at,NULL';
        }
        return Validator::make($req->all(), $rules, $messages, $attributes);
    }

    // Index Page Table
    public function index(Request $req)
    {
        try {
            $data = Quotation::where('outlet_id', $req->outlet_id);
            // filter date
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('transaction_date', [$req->startDate . ' 00:00:00', $req->endDate . ' 23:59:59']);
            }
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('code', function ($data) {
                    return $data->code;
                })
                ->editColumn('transaction_date', function ($data) {
                    return date('d-m-Y', strtotime($data->transaction_date));
                })
                ->editColumn('total_amount', function ($data) {
                    return number_format($data->total_amount, 0, '.', '.');
                })
                ->editColumn('final_amount', function ($data) {
                    return number_format($data->final_amount, 0, '.', '.');
                })
                ->editColumn('status', function ($data) {
                    if ($data->status_id == 0) {
                        $status = "Baru";
                    } else if ($data->status_id == 1) {
                        $status = "Sudah Dikirim";
                    } else {
                        $status = "SO";
                    }
                    return $status;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Index Sales Order Table
    public function indexSo(Request $req)
    {
        try {
            $data = Quotation::where('outlet_id', $req->outlet_id)->where('status_id', '!=', 2);
            // filter date
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('transaction_date', [$req->startDate . ' 00:00:00', $req->endDate . ' 23:59:59']);
            }
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('code', function ($data) {
                    return $data->code;
                })
                ->editColumn('transaction_date', function ($data) {
                    return date('d-m-Y', strtotime($data->transaction_date));
                })
                ->editColumn('total_amount', function ($data) {
                    return number_format($data->total_amount, 0, '.', '.');
                })
                ->editColumn('tax_amount', function ($data) {
                    return number_format($data->tax_amount, 0, '.', '.');
                })
                ->editColumn('surcharge_amount', function ($data) {
                    return number_format($data->surcharge_amount, 0, '.', '.');
                })
                ->editColumn('final_amount', function ($data) {
                    return number_format($data->final_amount, 0, '.', '.');
                })
                ->editColumn('status', function ($data) {
                    if ($data->status_id == 0) {
                        $status = "Baru";
                    } else if ($data->status_id == 1) {
                        $status = "Sudah Dikirim";
                    } else {
                        $status = "SO";
                    }
                    return $status;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get(Request $req, $id)
    {
        try {
            $data = Quotation::where([
                ['id', $id],
                ['outlet_id', $req->outlet_id]
            ])->first();
            if ($data == null) {
                return response()->make('', 204);
            }
            $data->outlet_address = $data->outlet->address ?? '';
            $data->outlet_image = $data->outlet->image ?? '';
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // store
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $quotation = DB::transaction(function () use ($req) {
                $quotation = new Quotation;
                $quotation->outlet_id = $req->outlet_id;
                $quotation->customer_type_id = $req->customer_type_id ?? null;
                $customerType = CustomerType::find($quotation->customer_type_id);
                $quotation->customer_id = $req->customer_id;
                // payment method
                $quotation->payment_method_name = "Cash";
                if ($req->payment_method == 2) {
                    $quotation->payment_method_id = $req->payment_method_id;
                    $accountName = PaymentMethod::find($quotation->payment_method_id);
                    if ($accountName) {
                        $quotation->payment_method_name = $accountName->name;
                    } else {
                        $quotation->payment_method_name = "Cash";
                    }
                }
                $quotation->code = $req->code;
                $quotation->transaction_date = $req->transaction_date == "" ? date('Y-m-d') : $req->transaction_date;
                $quotation->customer_type_name = $customerType->name ?? '';
                $quotation->customer_name = $req->customer_name;
                $quotation->customer_address = $req->address;
                $quotation->total_amount = $req->total_amount;
                $quotation->final_amount = $req->final_amount;
                $quotation->total_discount_amount = $req->total_discount_amount;
                $quotation->tax_amount = str_replace(['.', ','], ['', ''], $req->tax_amount);
                $quotation->tax_percentage = $req->tax_percentage;
                $quotation->surcharge_name = $req->surcharge_name ?? '';
                $quotation->surcharge_amount = str_replace(['.', ','], ['', ''], $req->surcharge_amount);
                $quotation->shipping_payment = str_replace(['.', ','], ['', ''], $req->shipping_payment);
                $quotation->description = $req->description;
                $quotation->save();
                // store quotation details
                QuotationHelper::storeQuotationDetails($req, $quotation);
                return $quotation;
            });
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Membuat Quotation!',
                'id' => $quotation->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // update
    public function update(Request $req, $id)
    {
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $quotation = DB::transaction(function () use ($req, $id) {
                $quotation = Quotation::find($id);
                if (!$quotation) {
                    return response()->make('', 204);
                }
                $quotation->customer_type_id = $req->customer_type_id ?? null;
                $customerType = CustomerType::find($quotation->customer_type_id);
                $quotation->customer_id = $req->customer_id;
                // payment method
                if ($req->payment_method >= 2) {
                    $quotation->payment_method_id = $req->payment_method;
                    $accountName = PaymentMethod::find($quotation->payment_method_id);
                    if ($accountName) {
                        $quotation->payment_method_name = $accountName->name;
                    } else {
                        $quotation->payment_method_name = "Cash";
                    }
                }
                $quotation->transaction_date = $req->transaction_date == "" ? date('Y-m-d') : $req->transaction_date;
                $quotation->customer_type_name = $customerType->name ?? '';
                $quotation->customer_name = $req->customer_name;
                $quotation->customer_address = $req->address;
                $quotation->total_amount = $req->total_amount;
                $quotation->final_amount = $req->final_amount;
                $quotation->total_discount_amount = $req->total_discount_amount;
                $quotation->tax_amount = str_replace(['.', ','], ['', ''], $req->tax_amount);
                $quotation->tax_percentage = $req->tax_percentage ?? 0;
                $quotation->surcharge_name = $req->surcharge_name ?? '';
                $quotation->surcharge_amount = str_replace(['.', ','], ['', ''], $req->surcharge_amount);
                $quotation->shipping_payment = str_replace(['.', ','], ['', ''], $req->shipping_payment);
                $quotation->description = $req->description;
                $quotation->save();
                // remove old quotation details
                QuotationDetail::where('quotation_id', $quotation->id)->forceDelete();
                // store quotation details
                QuotationHelper::storeQuotationDetails($req, $quotation);
                return $quotation;
            });
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Membuat Quotation!',
                'id' => $quotation->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get detailed quotation data
    public function getDetailedQuotation(Request $req, $id)
    {
        $data = Quotation::with('quotationDetails')
            ->with('quotationDetails.product')
            ->with('customerType:id,name')
            ->find($id);
            if (!$data) {
                // data not found response
                return response()->json([
                    'title' => 'not found',
                    'message' => 'data tidak ditemukan',
                    'id' => $id
                ], 204);
            }
        $data->transaction_date = date('Y-m-d', strtotime($data->transaction_date));
        $data->quotationDetails->transform(function($item) {
            $item->stock = ProductHelper::getStock($item->product);
            return $item;
        });
        return response()->json($data, 200);
    }

    // delete
    public function delete($id)
    {
        try {
            $quotation = Quotation::find($id);
            $quotation->delete();
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Quotation'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // quotation helper
    // generate sale order code
    public function generateSaleOrderCode(Request $req)
    {
        $number = CashierHelper::generateQuotationCode($req);
        return response()->json([
            'number' => $number
        ], 200);
    }

}
