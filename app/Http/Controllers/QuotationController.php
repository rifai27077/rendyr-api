<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Quotation;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Models\ProductMaterial;
use App\Models\Inventory;
use App\Models\ProductVariance;
use App\Models\ProductXBundle;
use App\Models\ProductXProductMaterial;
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
            'order_items' => 'required',          
        ];
        $this->messages = [
            '*.required' => 'Kolom :attribute tidak boleh kosong',
            
        ];
        $this->attributes = [
            'outlet_id' => 'Outlet',
            'customer_id' => 'Pelanggan',
            'code' => 'No.Quotation',
            'order_items' => 'Item Order',
          
        ];
        if ($id) {
            $this->rules['code'] = 'nullable|unique:products,code,' . $id . ',id,deleted_at,NULL';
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
                $data->whereBetween('transaction_date', [$req->startDate.' 00:00:00',$req->endDate.' 23:59:59']);
            
            }
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('code', function ($data) {
                    return $data->code;
                })
                ->addColumn('customer_name', function ($data) {
                    return $data->customer_name;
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
                // ->editColumn('surcharge_amount', function ($data) {
                //     return number_format($data->surcharge_amount, 0, '.', '.');
                // }) 
                ->editColumn('final_amount', function ($data) {
                    return number_format($data->final_amount, 0, '.', '.');
                })
                ->editColumn('status', function ($data) {
                    if($data->status_id == 0){
                        $status = "Baru";
                    }else if($data->status_id == 1){
                        $status = "Sudah Dikirim";
                    }else{
                        $status = "Selesai";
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
             
             return response()->json($data);
         } catch (\Exception $e) {
             // Return Exception Message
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
                $quotation->customer_type_id = $customer->customer_type_id;
                $quotation->customer_type_name = $customer->customerType->name;
                $quotation->customer_name = $customer->name;
                $quotation->customer_address = $customer->address;
                
                $quotation->code = $req->code;

                if($req->transaction_date == null){
                    $dates = Carbon::now()->format('Y-m-d H:i:s');
                }else{
                    $dates = $req->transaction_date;
                }

                $quotation->transaction_date = $dates;
                $quotation->total_amount = $req->total_amount;
                $quotation->total_discount_amount = $req->total_discount_amount;
                $quotation->final_amount = $req->final_amount;
                $quotation->tax_amount = $req->tax_amount;
                $quotation->tax_percentage = $req->tax_percentage;
                $quotation->surcharge_amount = $req->surcharge_amount;
                // $quotation->description = $req->description;
                $quotation->shipping_payment = $req->shipping_payment;
                $quotation->description = $req->description;
                $quotation->status_id = 0;

                // status id 
                /**
                 * 0 = baru
                 * 1 = sudah dikirim
                 * 2 = selesai
                 */

                $quotation->save();

                $items = json_decode($req->order_items,true) ;
                // dd($items);

                foreach ($items as $item ) {
                    $detail = new QuotationDetail();
                    $detail->outlet_id = $req->outlet_id;
                    $detail->quotation_id = $quotation->id;
                    $detail->product_id = $item[5];
                    
                    // get product data
                    $productData = Product::find($detail->product_id);
                    $detail->product_name = $productData->name;

                    // product qty
                    $qty = explode(" ",$item[3]);
                    $detail->quantity = $qty[0];
                    $detail->unit_amount = $productData->sales_price;
                    $detail->amount = intVal($productData->sales_price)*$qty[0];

                    // product variance

                    if($item[6] != null){
                        $detail->product_variance_id = intVal($item[6]);
                        $varianceName = ProductVariance::where('id',$detail->product_variance_id)->first();
                        // dd( $varianceName->name);
                        $detail->product_variance_name = $varianceName->name;

                        // get product variance data
                        $variant = ProductXProductVariance::where('outlet_id',$req->outlet_id)->where('product_variance_id',$detail->product_variance_id)->first();
                        $detail->product_variance_amount = $variant->additional_price;
                        
                    }

                    // discount
                    $disc = explode("%",$item[2]);
                    $detail->discount_percentage = intVal($disc[0]);
                    $detail->discount_amount = ($detail->amount*intVal($disc[0]))/100 ;
                    
                    $detail->total_amount = intVal($productData->sales_price)*intVal($qty[0]);
                    
                    // final amount
                    $final = explode(".",$item[4]);
                    $finalAmount = "";
                    foreach ($final as $finals) {
                        $finalAmount = $finalAmount."".$finals; 
                    }
                    $detail->final_amount = intVal($finalAmount)+(intVal($detail->product_variance_amount)*intVal($qty[0]));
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
    public function update(Request $req,$id)
    {
        // dd($req);
        $validator = $this->validation($req,$id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            
            
            $quotation = DB::transaction(function () use ($req,$id) {
                
                $quotation = Quotation::find($id);
                $quotation->outlet_id = $req->outlet_id;
                
                // get customer data
                $customer = Customer::find($req->customer_id);
                // customer
                $quotation->customer_id = $req->customer_id;
                $quotation->customer_type_id = $customer->customer_type_id;
                $quotation->customer_type_name = $customer->customerType->name;
                $quotation->customer_name = $customer->name;
                $quotation->customer_address = $customer->address;
                
                $quotation->code = $req->code;

                if($req->transaction_date == null){
                    $dates = Carbon::now()->format('Y-m-d H:i:s');
                }else{
                    $dates = $req->transaction_date;
                }

                $quotation->transaction_date = $dates;

                // get amount
                $detail = QuotationDetail::where([
                    ['outlet_id',$req->outlet_id],
                    ['quotation_id',$id],
                ])->selectRaw('SUM(total_amount) as total_amount,SUM(final_amount) as final_amount')->get();

                // get amount
                $taxAmount = intVal($detail[0]->total_amount)*intVal($req->tax_percentage)/100;

                $quotation->total_amount = $detail[0]->total_amount;
                $quotation->final_amount = $detail[0]->final_amount+intVal($req->surcharge_amount)+intVal($req->shipping_payment)+$taxAmount;
                $quotation->tax_percentage = intVal($req->tax_percentage);
                
        
                
                $quotation->tax_amount = $taxAmount;
                $quotation->surcharge_amount = intVal($req->surcharge_amount);
                // $quotation->description = $req->description;
                $quotation->shipping_payment = intVal($req->shipping_payment);
                $quotation->description = $req->description;
                $quotation->status_id = $req->status_id;

                // status id 
                /**
                 * 0 = baru
                 * 1 = sudah dikirim
                 * 2 = selesai
                 */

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

    

    // Select Product Varian
    public function selectProductVarian(Request $req)
    {
        try {
            $data = ProductVariance::where('outlet_id', $req->outlet_id)->whereDoesntHave('productXProductVariance', function (Builder $query) use ($req) {
                $query->where('product_id', $req->id);
            })->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $purpose = 'select';
                    $productId = $req->id;
                    return view('component.product_varian_action_column', compact('data', 'purpose', 'productId'))->render();
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store Product Varian
    public function storeProductVarian(Request $req)
    {
        try {
            // Store Data
            $data = new ProductXProductVariance;
            $data->outlet_id = $req->outlet_id;
            $data->product_id = $req->product_id;
            $data->product_variance_id = $req->product_variance_id;
            $data->additional_price = $req->additional_price;
            $data->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!'
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function changeProductVarianAdditionalPrice(Request $req)
    {
        try {
            // Change Price
            $data = ProductXProductVariance::where([
                ['product_id', $req->product_id],
                ['product_variance_id', $req->product_variance_id]
            ])->first();
            $data->additional_price = $req->additional_price;
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!'
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deleteProductVarian(Request $req)
    {
        try {
            // Delete Data
            ProductXProductVariance::where([
                ['product_id', $req->product_id],
                ['product_variance_id', $req->product_variance_id]
            ])->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getUnbundledDataTable(Request $req)
    {
        try {
            $data = Product::where([
                ['is_bundle', 0],
                ['outlet_id', $req->outlet_id]
            ])->whereNotIn('id', json_decode($req->selected_id));
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name ?? '';
                })
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('has_varian', function ($data) {
                    return json_encode($data->productXProductVariances);
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Product With No Promo
    public function getNoPromo(Request $req, $promo_id)
    {
        try {
            $data = Product::has('productCategory')->where([
                ['promo_id', null],
                ['outlet_id', $req->outlet_id]
            ]);
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getProductHasProductMaterial(Request $req)
    {
        try {
            $data = Product::has('productCategory')->where([
                ['is_retail', 0],
                ['outlet_id', $req->outlet_id]
            ]);
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getNoProductMaterial(Request $req)
    {
        try {
            $data = Product::has('productCategory')->where([
                ['is_retail', 1],
                ['is_bundle', 0],
                ['outlet_id', $req->outlet_id]
            ]);
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function activateRecipe(Request $req)
    {
        try {
            $products = json_decode($req->products_id, true);
            foreach ($products as $value) {
                $product = Product::find($value['id']);
                $product->is_retail = 0;
                $product->save();
            }
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Produk!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function nonActivateRecipe(Request $req, $id)
    {
        try {
            $product = Product::find($id);
            $product->is_retail = 1;
            $product->save();
            $productXProductMaterial = ProductXProductMaterial::where('product_id', $id);
            $productXProductMaterial->forceDelete();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menonaktifkan Resep!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // quotation helper
    // generate sale order code
    public function generateSaleOrderCode(Request $req)
    {
        $resultCode = '';
        $payment = Quotation::whereDate('transaction_date', date('Y-m-d'));
        if ($payment->count() == 999) {
            $resultCode = "999";
        } else {
            $resultCode = str_pad(($payment->count() + 1), 2, 0, STR_PAD_LEFT);
        }
        return response()->json([
            
            'code' => "QO-" . Carbon::now()->format('Ymd') . $resultCode
        ]); 
    }


    // Quotation Detail

    // Index Page Table
    public function indexDetail(Request $req,$id)
    {
        try {
            $data = QuotationDetail::where('outlet_id', $req->outlet_id)->where('quotation_id',$id);
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('product_name', function ($data) {
                    $variance = "";
                    if($data->product_variance_id != null ||$data->product_variance_id != 0){
                        $variance =  $data->productVariance->name;
                        return $data->product_name." - ".$variance;
                    }else{
                        return $data->product_name;
                    }
                })
                ->addColumn('quantity', function ($data) {
                    return $data->quantity.' Pcs';
                })
                ->editColumn('unit_amount', function ($data) {
                    if($data->product_variance_id != null ||$data->product_variance_id != 0){
                        return number_format($data->product_variance_amount+$data->unit_amount, 0, '.', '.');
                    }else{
                        return number_format($data->product_variance_amount, 0, '.', '.');
                    }
                })
                ->editColumn('discount', function ($data) {
                    return $data->discount_percentage.'%';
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
    public function byQuotationId(Request $req,$id)
    {
        try {
            $data = QuotationDetail::where('outlet_id', $req->outlet_id)->where('quotation_id',$id);
            return response()->json($data->get());
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getDetail(Request $req,$id)
    {
        try {
            $data = QuotationDetail::find($id);
            
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateDetail(Request $req,$id)
    {
        // dd($req);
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
            $detail->amount = intVal($productData->sales_price)*intVal($req->qty);
            
            // product variance
            if(isset($req->variance)){
                $detail->product_variance_id = intVal($req->variance);
                // get product variance data
                $variant = ProductXProductVariance::where('outlet_id',$req->outlet_id)->where('product_variance_id',$detail->product_variance_id)->first();
                $detail->product_variance_amount = $variant->additional_price;
            }else{
                $detail->product_variance_id = $detail->product_variance_id;
                // get product variance data
                $variant = ProductXProductVariance::where('outlet_id',$req->outlet_id)->where('product_variance_id',$detail->product_variance_id)->first();
                $detail->product_variance_amount = $variant->additional_price;
            }
            // discount
            
            $detail->discount_percentage = intVal($req->disc);
            $detail->discount_amount = ($detail->amount*intVal($req->disc))/100 ;
            
            $detail->total_amount = intVal($productData->sales_price)*intVal($req->qty);
            
            // final amount
            // $final = explode(".",$item[4]);
            $finalAmount =  $detail->unit_amount*intVal($req->qty) - (($detail->unit_amount*intVal($req->qty))*intVal($req->disc)/100);
            // foreach ($final as $finals) {
            //     $finalAmount = $finalAmount."".$finals; 
            // }
            $detail->final_amount = intVal($finalAmount)+(intVal($detail->product_variance_amount)*intVal($req->qty));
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
            $detail->amount = intVal($productData->sales_price)*intVal($req->qty);
            
            // product variance
            if(isset($req->variance)){
                $detail->product_variance_id = intVal($req->variance);
                // get product variance data
                $variant = ProductXProductVariance::where('outlet_id',$req->outlet_id)->where('product_variance_id',$detail->product_variance_id)->first();
                $detail->product_variance_amount = $variant->additional_price;
            }else{
                $detail->product_variance_id = $detail->product_variance_id;
                // get product variance data
                $variant = ProductXProductVariance::where('outlet_id',$req->outlet_id)->where('product_variance_id',$detail->product_variance_id)->first();
                $detail->product_variance_amount = $variant->additional_price;
            }
            // discount
            
            $detail->discount_percentage = intVal($req->disc);
            $detail->discount_amount = ($detail->amount*intVal($req->disc))/100 ;
            
            $detail->total_amount = intVal($productData->sales_price)*intVal($req->qty);
            
            // final amount
            // $final = explode(".",$item[4]);
            $finalAmount =  $detail->unit_amount*intVal($req->qty) - (($detail->unit_amount*intVal($req->qty))*intVal($req->disc)/100);
            // foreach ($final as $finals) {
            //     $finalAmount = $finalAmount."".$finals; 
            // }
            $detail->final_amount = intVal($finalAmount)+(intVal($detail->product_variance_amount)*intVal($req->qty));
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
  

    public function deleteDetail(Request $req,$id)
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
