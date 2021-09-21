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
                    return 'Rp ' . number_format($data->total_amount, 0, '.', '.');
                })
                ->editColumn('tax_amount', function ($data) {
                    return 'Rp ' . number_format($data->tax_amount, 0, '.', '.');
                })
                ->editColumn('surcharge_amount', function ($data) {
                    return 'Rp ' . number_format($data->surcharge_amount, 0, '.', '.');
                })
                ->editColumn('final_amount', function ($data) {
                    return 'Rp ' . number_format($data->final_amount, 0, '.', '.');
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
                $quotation->final_amount = $req->final_amount;
                $quotation->tax_amount = $req->tax_amount;
                $quotation->tax_percentage = $req->tax_percentage;
                $quotation->surcharge_amount = $req->surcharge_amount;
                $quotation->description = $req->description;
                $quotation->shipping_payment = $req->shipping_payment;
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
    public function update(Request $req, $id)
    {
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $query = DB::transaction(function () use ($req, $id) {
                $product = Product::find($id);
                // Upload Image
                if ($req->hasFile('product_image')) {
                    // Delete Old Image
                    if ($product->image !== 'default-product.svg') {
                        unlink(public_path('image/product/' . $product->image));
                    }
                    // Upload Image
                    $image = $req->file('product_image');
                    $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('image/product'), $imageName);
                    $product->image = $imageName;
                }
                $product->outlet_id = $req->outlet_id;
                $product->is_service = $req->type;
                $product->product_category_id = $req->product_category_id;
                $product->code = $req->code;
                $product->name = $req->name;
                $product->is_bundle = $req->is_bundle ?? 0;
                $maintain_stock = $req->maintain_stock ?? 0;
                if ($product->is_bundle == 1) {
                    $bundleData = json_decode($req->bundle_data);
                    foreach ($bundleData as $key => $value) {
                        $contentProduct = Product::find($value[3]);
                        if ($contentProduct->maintain_stock == 1) {
                            $maintain_stock = 1;
                            break;
                        }
                    }
                }
                $product->maintain_stock = $maintain_stock;
                $product->sales_price = str_replace(['.', ','], ['', ''], $req->sales_price);
                $product->description = $req->description;
                $product->save();
                if ($product->is_retail == 1) {
                    $productXProductMaterial = ProductXProductMaterial::where('product_id', $product->id)->first();
                    // Update ProductMaterial
                    $material = ProductMaterial::find($productXProductMaterial->product_material_id);
                    $material->is_bundle = $product->is_bundle;
                    $material->is_retail = $product->is_retail;
                    $material->name = $req->name;
                    $material->description = $req->description;
                    $material->expired_date = $req->expired_date == "" ? null : $req->expired_date;
                    $material->save();
                    // Update Inventory
                    $inventory = Inventory::where('product_material_id', $material->id)->first();
                    $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price != "" ? $req->unit_price : $product->sales_price);
                    $inventory->save();
                }
                // Update Parent Product Bundle
                if ($product->contentProductBundle) {
                    $parentProduct = Product::find($product->contentProductBundle->parentProduct->id);
                    if ($parentProduct->maintain_stock == 0) {
                        $parentProduct->maintain_stock = $product->maintain_stock;
                    }
                    $parentProduct->save();
                }
                // Delete Old ProductXBundle
                ProductXBundle::where('parent_product_id', $id)->forceDelete();
                if ($product->is_bundle == 1) {
                    // Insert ProductXBundle
                    $bundleData = json_decode($req->bundle_data);
                    foreach ($bundleData as $data) {
                        $productXBundle = new ProductXBundle();
                        $productXBundle->outlet_id = $req->outlet_id;
                        $productXBundle->parent_product_id = $product->id;
                        $productXBundle->content_product_id = $data[3];
                        $productXBundle->content_product_name = $data[1];
                        $productXBundle->quantity = explode(" ", $data[2])[0];
                        $productXBundle->save();
                    }
                }
                return $product;
            });
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Produk!',
                'id' => $query->id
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

    // get Product Varian
    public function getProductVarian(Request $req, $product_id)
    {
        try {
            $data = ProductXProductVariance::where([
                ['product_id', $product_id],
                ['outlet_id', $req->outlet_id]
            ])->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($data) {
                    return $data->productVariance->name ?? '';
                })
                ->addColumn('action', function ($data) use ($product_id, $req) {
                    $productId = $product_id;
                    $req->has('purpose') && $req->purpose == 'cashier' ? $purpose = 'cashier' : $purpose = 'display';
                    return view('component.product_varian_action_column', compact('data', 'productId', 'purpose'))->render();
                })
                ->addColumn('product_image', function (ProductXProductVariance $data) use ($req) {
                    return $data->product->image ?? 'default-product.svg';
                })
                ->addColumn('product_name', function ($data) use ($req) {
                    return $data->product->name ?? '';
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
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
    public function generateSaleOrderCode()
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
                    return $data->product_name;
                })
                ->addColumn('quantity', function ($data) {
                    return $data->quantity.' Pcs';
                })
                ->editColumn('unit_amount', function ($data) {
                    return 'Rp ' . number_format($data->unit_amount, 0, '.', '.');
                })
                ->editColumn('product_variance', function ($data) {
                    if($data->product_variance_id != null ||$data->product_variance_id != 0){
                        return $data->productVariance->name;
                    }else{
                        return "-";
                    }
                })
                ->editColumn('surcharge_variance', function ($data) {
                    if($data->product_variance_id != null ||$data->product_variance_id != 0){
                        return 'Rp ' . number_format($data->product_variance_amount, 0, '.', '.');
                    }else{
                        return 'Rp ' . 0;
                    }
                })
                ->editColumn('discount', function ($data) {
                    return $data->discount_percentage.'%';
                })
                ->editColumn('final_amount', function ($data) {
                    return 'Rp ' . number_format($data->final_amount, 0, '.', '.');
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
