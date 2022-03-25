<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Helpers\QuotationHelper;
use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Quotation;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Models\PaymentMethod;
use App\Models\ProductVariance;
use App\Models\ProductXProductVariance;
use App\Models\QuotationDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{

    private $rules, $messages, $attributes;

    // Validation
    public function validation(Request $req, $id = null)
    {
        $this->rules = [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'code' => 'nullable|unique:products,code,NULL,id,deleted_at,NULL',
            'customer_id' => 'required|exists:App\Models\Customer,id',
            'payment_method' => 'required'
        ];
        $this->messages = [
            '*.required' => 'Kolom :attribute tidak boleh kosong',
        ];
        $this->attributes = [
            'outlet_id' => 'Outlet',
            'customer_id' => 'Pelanggan',
            'code' => 'No.Quotation',
            'order_items' => 'Item Order',
            'payment_method' => 'Metode Pembayaran'

        ];
        if ($id) {
            $this->rules['code'] = 'nullable|unique:products,code,' . $id . ',id,deleted_at,NULL';
        }
        return Validator::make($req->all(), $this->rules, $this->messages, $this->attributes);
    }

    public function newValidation(Request $req, $id = null)
    {
        $this->rules = [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'code' => 'nullable|unique:App\Models\Quotation,code,NULL,id,deleted_at,NULL',
            'customer_id' => 'required|exists:App\Models\Customer,id',
            // 'address' => 'required',
            'order_items' => 'required',
            'payment_method' => 'required',
            'payment_method_id' => 'nullable'
        ];
        $this->messages = [
            '*.required' => 'Kolom :attribute tidak boleh kosong',
        ];
        $this->attributes = [
            'outlet_id' => 'Outlet',
            'customer_id' => 'Pelanggan',
            'code' => 'No. Quotation',
            'order_items' => 'Item order',
            'payment_method' => 'Metode pembayaran',
            'payment_method_id' => 'Rekening Bank',
            'address' => 'Alamat Pelanggan'
        ];
        if ($req->payment_method == '2') {
            $this->rules['payment_method_id'] = 'required';
        }
        if ($id) {
            $this->rules['code'] = 'nullable|unique:App\Models\Quotation,code,' . $id . ',id,deleted_at,NULL';
        }
        return Validator::make($req->all(), $this->rules, $this->messages, $this->attributes);
    }

    // Index Page Table
    public function index(Request $req)
    {
        try {
            $data = Quotation::where('outlet_id', $req->outlet_id);
            if ($req->startDate && $req->endDate) {
                // $data->WhereBetween('created_at', [$req->startDate, $req->endDate]);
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
                // ->editColumn('tax_amount', function ($data) {
                //     return number_format($data->tax_amount, 0, '.', '.');
                // })
                // ->editColumn('surcharge_amount', function ($data) {
                //     return number_format($data->surcharge_amount, 0, '.', '.');
                // })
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
            if ($req->startDate && $req->endDate) {
                // $data->WhereBetween('created_at', [$req->startDate, $req->endDate]);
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
            if ($data == null)             {
                return response()->make('', 204);
            }
            $data->outlet_address = $data->outlet->address ?? '';
            $data->outlet_image = $data->outlet->image ?? '';
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Data
    public function store(Request $req)
    {
        // dd($req);
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {


            $quotation = DB::transaction(function () use ($req) {

                $quotation = new Quotation();
                $quotation->outlet_id = $req->outlet_id;

                // get customer data
                $customer = Customer::find($req->customer_id);
                // customer
                $quotation->customer_id = $req->customer_id;

                if ($customer->customer_type_id != null) {
                    $quotation->customer_type_id = $customer->customer_type_id;
                    $quotation->customer_type_name = $customer->customerType->name;
                } else {
                    $quotation->customer_type_id = null;
                    $quotation->customer_type_name = "No Customer Type";
                }

                $quotation->customer_name = $customer->name;
                $quotation->customer_address = $customer->address;

                $quotation->code = $req->code;

                if ($req->transaction_date == null) {
                    $dates = Carbon::now()->format('Y-m-d H:i:s');
                } else {
                    $dates = $req->transaction_date;
                }

                $quotation->transaction_date = $dates;
                $quotation->total_amount = $req->total_amount;
                $quotation->total_discount_amount = $req->total_discount_amount;
                $quotation->final_amount = $req->final_amount;
                $quotation->tax_amount = $req->tax_amount;
                $quotation->tax_percentage = $req->tax_percentage;
                $quotation->surcharge_amount = intVal(str_replace('.', '', $req->surcharge_amount));
                // $quotation->description = $req->description;
                $quotation->shipping_payment = intVal(str_replace('.', '', $req->shipping_payment));
                $quotation->description = $req->description;
                $quotation->status_id = 0;

                if ($req->payment_method >= 2) {
                    $quotation->payment_method_id = $req->payment_method;
                    $rekName = PaymentMethod::find($quotation->payment_method_id);
                    if ($rekName != null) {
                        $quotation->payment_method_name = $rekName->name;
                    } else {
                        $quotation->payment_method_name = "Cash";
                    }
                } else {
                    $quotation->payment_method_id = 1;
                    $quotation->payment_method_name = "Cash";
                }
                // status id
                /**
                 * 0 = baru
                 * 1 = sudah dikirim
                 * 2 = selesai
                 */

                $quotation->save();

                $items = json_decode($req->order_items, true);


                // dd($items);
                foreach ($items as $item) {
                    $detail = new QuotationDetail();
                    $detail->outlet_id = $req->outlet_id;
                    $detail->quotation_id = $quotation->id;
                    $detail->product_id = $item[5];

                    // get product data
                    $productData = Product::find($detail->product_id);
                    $detail->product_name = $productData->name;

                    // product qty
                    $qty = explode(" ", $item[3]);
                    $detail->quantity = $qty[0];
                    $detail->unit_amount = $productData->sales_price;
                    $detail->amount = intVal($productData->sales_price) * $qty[0];

                    // product variance
                    if (is_null($item[6]) != true) {
                        // dd( $item[6]);
                        $detail->product_variance_id = intVal($item[6]);
                        $varianceName = ProductVariance::where('id', $detail->product_variance_id)->first();

                        $detail->product_variance_name = $varianceName->name;

                        // get product variance data
                        $variant = ProductXProductVariance::where('outlet_id', $req->outlet_id)->where('product_variance_id', $detail->product_variance_id)->first();
                        $detail->product_variance_amount = $variant->additional_price;
                    }

                    // discount
                    if ($item[7] == 0) {
                        $disc = explode("%", $item[2]);
                        $detail->discount_percentage = intVal($disc[0]);
                        $detail->discount_amount = ($detail->amount * intVal($disc[0])) / 100;
                    } else {
                        $disc = explode(".", $item[2]);
                        $df = "";
                        foreach ($disc as $index => $val) {
                            $df = $df . "" . $val;
                        }
                        // dd($df);
                        $detail->discount_percentage = intVal($df);
                        $detail->discount_amount = intVal($df);
                    }

                    // $detail->total_amount = intVal($productData->sales_price)*intVal($qty[0]);
                    $detail->total_amount = $req->total_amount;


                    // final amount
                    $final = explode(".", $item[4]);
                    $finalAmount = "";
                    foreach ($final as $finals) {
                        $finalAmount = $finalAmount . "" . $finals;
                    }

                    // $detail->final_amount = intVal($finalAmount)+(intVal($detail->product_variance_amount)*intVal($qty[0]));
                    $detail->final_amount = intVal($finalAmount);
                    $detail->item_notes = "";

                    $detail->save();
                }
            });

            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Quotation!',
                // 'id' => $quotation->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update Data
    public function update(Request $req, $id)
    {
        // dd($req);
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {


            $quotation = DB::transaction(function () use ($req, $id) {

                $quotation = Quotation::find($id);
                $quotation->outlet_id = $req->outlet_id;

                // get customer data
                $customer = Customer::find($req->customer_id);
                // customer
                $quotation->customer_id = $req->customer_id;

                if ($customer->customer_type_id != null) {
                    $quotation->customer_type_id = $customer->customer_type_id;
                    $quotation->customer_type_name = $customer->customerType->name;
                } else {
                    $quotation->customer_type_id = null;
                    $quotation->customer_type_name = "No Customer Type";
                }

                $quotation->customer_name = $customer->name;
                $quotation->customer_address = $customer->address;

                $quotation->code = $req->code;

                if ($req->transaction_date == null) {
                    $dates = Carbon::now()->format('Y-m-d H:i:s');
                } else {
                    $dates = $req->transaction_date;
                }

                $quotation->transaction_date = $dates;

                // get amount
                $detail = QuotationDetail::where([
                    ['outlet_id', $req->outlet_id],
                    ['quotation_id', $id],
                ])->get();

                $total_amount = 0;
                $final_amount = 0;
                $variance_amount = 0;
                $taxAmount = 0;
                $discount_amount = 0;

                foreach ($detail as $det) {
                    $discount_amount = $discount_amount + intVal($det['discount_amount']);
                    $total_amount = $total_amount + (intVal($det['unit_amount']) * intVal($det['quantity']));
                    $final_amount = $final_amount + $det['final_amount'];
                    $variance_amount = $variance_amount + ($det['product_variance_amount'] * $det['quantity']);
                    $taxAmount = $taxAmount + ((intVal($det['unit_amount']) * intVal($det['quantity']) - intVal($det['discount_amount'])) * intVal($req->tax_percentage) / 100);
                    // dd($det['total_amount']-(intVal($det['total_amount'])*intVal($req->tax_percentage)/100));
                    // dd($taxmount);
                }

                // dd($taxAmount,$total_amount,$final_amount,$total_amount+$variance_amount-$discount_amount);


                // get amount

                $quotation->total_amount = $total_amount + $variance_amount - $discount_amount;
                $quotation->final_amount = $final_amount + intVal(str_replace('.', '', $req->surcharge_amount)) + intVal(str_replace('.', '', $req->shipping_payment)) + $taxAmount;
                $quotation->tax_percentage = intVal($req->tax_percentage);
                $quotation->total_discount_amount = $discount_amount;

                $quotation->tax_amount = $taxAmount;
                $quotation->surcharge_amount = intVal(str_replace('.', '', $req->surcharge_amount));
                // dd($quotation->surcharge_amount);
                // $quotation->description = $req->description;
                $quotation->shipping_payment = intVal(str_replace('.', '', $req->shipping_payment));
                $quotation->description = $req->description;
                $quotation->status_id = $req->status_id;

                if ($req->payment_method >= 2) {
                    $quotation->payment_method_id = $req->payment_method;
                    $rekName = PaymentMethod::find($quotation->payment_method_id);

                    if ($rekName != null) {
                        $quotation->payment_method_name = $rekName->name;
                    } else {
                        $quotation->payment_method_name = "Cash";
                    }
                } else {
                    $quotation->payment_method_id = 1;
                    $quotation->payment_method_name = "Cash";
                }

                // status id
                /**
                 * 0 = baru
                 * 1 = sudah dikirim
                 * 2 = selesai
                 */

                // dd($req,"INIIIIIIIIII");
                $quotation->save();
            });

            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Quotation!',
                // 'id' => $quotation->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // new store
    public function newStore(Request $req)
    {
        $validator = $this->newValidation($req);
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
                $quotation->tax_percentage = 10;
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

    // new update
    public function newUpdate(Request $req, $id)
    {
        $validator = $this->newValidation($req, $id);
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
        $data->transaction_date = date('Y-m-d', strtotime($data->transaction_date));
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

    // Delete Data
    public function delete($id)
    {
        try {
            $quotation = Quotation::find($id);
            // $productXProductMaterial = ProductXProductMaterial::where('product_id', $id);
            // // Delete Old Image
            // if ($product->image != 'default-product.svg') {
            //     unlink(public_path('image/product/' . $product->image));
            // }
            // // Delete Product Material
            // if ($product->is_retail == 1) {
            //     if (!empty($productXProductMaterial->first())) {
            //         ProductMaterial::whereId($productXProductMaterial->first()->product_material_id)->delete();
            //     }
            // }
            // // Delete ProductXBundle
            // if ($product->is_bundle == 1) {
            //     ProductXBundle::where('parent_product_id', $product->id)->forceDelete();
            // }
            // // Delete ProductXProductMaterial
            // if ($productXProductMaterial->count() != 0) {
            //     $productXProductMaterial->forceDelete();
            // }
            // Delete Product Data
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


    // Quotation Detail

    // Index Page Table
    public function indexDetail(Request $req, $id)
    {
        try {
            $data = QuotationDetail::where('outlet_id', $req->outlet_id)->where('quotation_id', $id)->with('product');
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('product_name', function ($data) {
                    $variance = "";
                    if ($data->product_variance_id != null || $data->product_variance_id != 0) {
                        $variance =  $data->productVariance->name;
                        return $data->product_name . " - " . $variance;
                    } else {
                        return $data->product_name;
                    }
                })
                ->addColumn('quantity', function ($data) {
                    if ($data->product->uom_id == 0) {
                        return $data->quantity . ' Pcs';
                    } else {
                        return $data->quantity . ' ' . $data->product->uom_name;
                    }
                })
                ->editColumn('unit_amount', function ($data) {
                    if ($data->product_variance_id != null || $data->product_variance_id != 0) {
                        return number_format($data->product_variance_amount + $data->unit_amount, 0, '.', '.');
                    } else {
                        return number_format($data->unit_amount, 0, '.', '.');
                    }
                })
                ->editColumn('discount', function ($data) {
                    if (strlen((string)$data->discount_percentage) <= 2) {
                        return $data->discount_percentage . '%';
                    } else {
                        return number_format($data->discount_percentage, 0, '.', '.');
                    }
                })
                ->editColumn('final_amount', function ($data) {
                    return number_format($data->final_amount, 0, '.', '.');
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    //
    public function byQuotationId(Request $req, $id)
    {
        try {
            $data = QuotationDetail::where('outlet_id', $req->outlet_id)->where('quotation_id', $id)->with('product');
            return response()->json($data->get());
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getDetail(Request $req, $id)
    {
        try {
            $data = QuotationDetail::with('product')->find($id);

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateDetail(Request $req, $id)
    {

        try {
            $detail = QuotationDetail::find($id);
            $detail->outlet_id = $detail->outlet_id;
            $detail->quotation_id = $detail->quotation_id;
            $detail->product_id = $detail->product_id;

            // get product data
            $productData = Product::find($detail->product_id);
            $detail->product_name = $detail->product_name;
            // product qty

            $detail->quantity = intVal($req->qty);
            $detail->unit_amount = $productData->sales_price;
            $detail->amount = intVal($productData->sales_price) * intVal($req->qty);

            // product variance
            if (isset($req->variance)) {
                $detail->product_variance_id = intVal($req->variance);
                $varianceName = ProductVariance::where('id', $detail->product_variance_id)->first();

                $detail->product_variance_name = $varianceName->name;
                // get product variance data
                $variant = ProductXProductVariance::where('outlet_id', $req->outlet_id)->where('product_variance_id', $detail->product_variance_id)->first();
                $detail->product_variance_amount = $variant->additional_price;
            } else {
                $detail->product_variance_id = $detail->product_variance_id;
                $detail->product_variance_name =  $detail->product_variance_name;
                // get product variance data
                $detail->product_variance_amount = $detail->product_variance_amount;
            }

            // dd($req);
            // discount

            if ($req->discountType == 0) {
                $detail->discount_amount = ($detail->amount * intVal($req->disc)) / 100;

                if ($detail->discount_percentage != intVal($req->disc)) {
                    $quotationDiscount = Quotation::find($detail->quotation_id);
                    $quotationDiscount->total_discount_amount = $quotationDiscount->total_discount_amount + $detail->discount_amount;
                    $quotationDiscount->save();
                }

                $detail->discount_percentage = intVal($req->disc);

                $detail->total_amount = intVal($productData->sales_price) * intVal($req->qty);

                // final amount
                // $final = explode(".",$item[4]);
                $finalAmount =  $detail->unit_amount * intVal($req->qty) - (($detail->unit_amount * intVal($req->qty)) * intVal($req->disc) / 100);
            } else {
                $d = explode('.', $req->disc);
                $df = "";
                foreach ($d as $val) {
                    $df = $df . "" . $val;
                }
                $detail->discount_amount = intVal($df);

                if ($detail->discount_percentage != intVal($df)) {
                    $quotationDiscount = Quotation::find($detail->quotation_id);
                    $quotationDiscount->total_discount_amount = $quotationDiscount->total_discount_amount + $detail->discount_amount;
                    $quotationDiscount->save();
                }

                $detail->discount_percentage = intVal($df);

                $detail->total_amount = intVal($productData->sales_price) * intVal($req->qty);

                // final amount
                // $final = explode(".",$item[4]);
                $finalAmount =  $detail->unit_amount * intVal($req->qty) - intVal($df);
            }
            // foreach ($final as $finals) {
            //     $finalAmount = $finalAmount."".$finals;
            // }
            $detail->final_amount = intVal($finalAmount) + (intVal($detail->product_variance_amount) * intVal($req->qty));
            $detail->item_notes = "";


            $detail->save();

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!'
            ]);

            // return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function addDetail(Request $req)
    {
        // dd($req);
        try {
            $detail = new QuotationDetail;
            $detail->outlet_id = $req->outlet_id;
            $detail->quotation_id = $req->quotation_id;
            $detail->product_id = $req->product_id;

            // get product data
            $productData = Product::find($detail->product_id);
            $detail->product_name = $productData->name;
            // product qty

            $detail->quantity = intVal($req->qty);
            $detail->unit_amount = $productData->sales_price;
            $detail->amount = intVal($productData->sales_price) * intVal($req->qty);

            // product variance
            if (isset($req->variance)) {
                $detail->product_variance_id = intVal($req->variance);
                // get product variance data
                $variant = ProductXProductVariance::where('outlet_id', $req->outlet_id)->where('product_variance_id', $detail->product_variance_id)->first();
                $detail->product_variance_amount = $variant->additional_price;
            } else {
                $detail->product_variance_id = 0;
                // get product variance data
                // $variant = ProductXProductVariance::where('outlet_id',$req->outlet_id)->where('product_variance_id',$detail->product_variance_id)->first();
                $detail->product_variance_amount = 0;
            }
            // discount


            $detail->total_amount = intVal($productData->sales_price) * intVal($req->qty);

            if ($req->discountType == 0) {
                $detail->discount_percentage = intVal($req->disc);
                $detail->discount_amount = ($detail->amount * intVal($req->disc)) / 100;

                $finalAmount =  $detail->unit_amount * intVal($req->qty) - (($detail->unit_amount * intVal($req->qty)) * intVal($req->disc) / 100);
            } else {
                $d = explode('.', $req->disc);
                $df = "";
                foreach ($d as $val) {
                    $df = $df . "" . $val;
                }
                $detail->discount_percentage = intVal($df);
                $detail->discount_amount =  intVal($df);

                $finalAmount =  $detail->unit_amount * intVal($req->qty) - intVal($df);
            }

            // final amount
            // $final = explode(".",$item[4]);
            // foreach ($final as $finals) {
            //     $finalAmount = $finalAmount."".$finals;
            // }
            $detail->final_amount = intVal($finalAmount) + (intVal($detail->product_variance_amount) * intVal($req->qty));
            // dd( $detail->final_amount);
            $detail->item_notes = "";

            $detail->save();

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!'
            ]);

            // return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    public function deleteDetail(Request $req, $id)
    {

        try {
            $data = QuotationDetail::find($id);
            $data->delete();

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
