<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'product_category_id' => 'required|numeric|exists:App\Models\ProductCategory,id',
            'promo_id' => 'required|exists:App\Models\Promo,id',
            'selling_type_id' => 'required|exists:App\Models\SellingType,id',
            'product_image' => 'nullable|mimes:jpeg,jpg,png|max:3072',
            'name' => 'required|min:3',
            'is_sales' => 'nullable',
            'sales_price' => 'nullable',
            'description' => 'nullable',
        ]);
    }


    // Index Page Table
    public function index(Request $req)
    {
        try {

            $data = Product::has('productCategory')->where('outlet_id', $req->outlet_id);

            // Filter Selling Type
            if ($req->sellingTypeId) {
                $data->where('selling_type_id', $req->sellingTypeId);
            }

            // Query Data
            return DataTables::of($data->get())
            ->addIndexColumn()
            ->addColumn('action', function($data) use($req) {
                $url = 'product';
                $outlet_id = $req->outlet_id;
                return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('category_name', function($data) {
                return $data->productCategory->name;
            })
            ->addColumn('selling_type_name', function($data) {
                return $data->sellingType->name;
            })
            ->addColumn('product_image', function($data) use ($req) {
                $image = $req->getSchemeAndHttpHost() . '/image/product/' . $data->productImage->name;
                return view('component.image_column', compact('image'));
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('sales_price', function($data) {
                return 'Rp ' . number_format($data->sales_price);
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get All For Sale Products Which Has Stock
    public function all(Request $req)
    {
        try {

            // Query Data
            $data = Product::whereHas('inventory', function(Builder $query) {
                $query->where('quantity', '!=', 0);
            })->where([
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1]
            ])->with('productImage', 'productCategory', 'inventory', 'promo')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
    

    // Get All For Sale Official Products Which Has Stock
    public function fetch(Request $req)
    {
        try {
            // Query Data
            $data = Product::has('productXProductMaterials')->where([
                ['outlet_id', $req->outlet_id], 
                ['selling_type_id', 1], 
                ['is_sales', 1]
            ])->with('productImage:id,name', 'promo:id,amount,is_percent')->paginate(8);
            $data->getCollection()->transform(function($item) {
                $arr = [];
                foreach ($item->productXProductMaterials as $productXProductMaterial) {
                    $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                    array_push($arr, $stock);
                }
                $item['stock'] = min($arr);
                return $item;
            });

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    
    public function otherProductDataTable(Request $req)
    {
        try {

            // Query Data
            $data = Product::where([
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1],
                ['selling_type_id', 2]
            ])->get();
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) use ($req) {
                $url = 'other-transaction';
                $outlet_id = $req->outlet_id;
                $role_id = $req->role_id;
                return view('component.other_transaction_action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
            })
            ->editColumn('sales_price', function($data) {
                return 'Rp ' . number_format($data->sales_price, null, null, '.');
            })
            ->addColumn('stock', function($data) {
                return $data->productXProductMaterials[0]->productMaterial->inventory->quantity . ' ' . $data->productXProductMaterials[0]->productMaterial->uom->name;
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get All For Sale Other Products Which Has Stock
    public function fetchOtherProduct(Request $req)
    {
        try {

            // Query Data
            $data = Product::where([
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1],
                ['selling_type_id', 2]
            ])->with('productImage', 'productCategory', 'promo')->get();
            $data->transform(function($item) {
                $arr = [];
                foreach ($item->productXProductMaterials as $productXProductMaterial) {
                    $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                    array_push($arr, $stock);
                }
                $item['stock'] = min($arr);
                return $item;
            });

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get 1 Row Data - Detail Page
    public function get(Request $req, $id)
    {
        try {
            // Query Data
            $data = Product::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->with('productImage:id,name', 'productCategory', 'promo', 'productXProductMaterials.productMaterial.inventory')->get();
            $data->transform(function($item) {
                $arr = [];
                foreach ($item->productXProductMaterials as $productXProductMaterial) {
                    $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                    array_push($arr, $stock);
                }
                $item['stock'] = min($arr);
                return $item;
            });

            // Return JSON
            return response()->json($data[0]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get All Order Histories - Detail Page
    public function orderHistory(Request $req, $id)
    {
        try {

            // Query Data
            $data = OrderDetail::with('order')->where([
                ['outlet_id', $req->outlet_id],
                ['product_id', $id]
            ])->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->removeColumn('id')
                ->addColumn('order_code', function ($data) {
                    return $data->order->code;
                })
                ->addColumn('order_customer_name', function ($data) {
                    return $data->order->customer_name;
                })
                ->addColumn('order_amount', function ($data) {
                    return  'Rp ' . number_format($data->amount);
                })
                ->addColumn('order_total_amount', function ($data) {
                    return  'Rp ' . number_format($data->total_amount);
                })
                ->editColumn('created_at', function($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->make(true);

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

            // Query Insert Product Image
            if ($req->hasFile('product_image')) {

                // Upload Image
                $image = $req->file('product_image');
                $imageName = Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/product'), $imageName);

                // Query Insert ProductImage
                $productImage = new ProductImage;
                $productImage->outlet_id = $req->outlet_id;
                $productImage->name = $imageName; 
                $productImage->description = $imageName;
                $productImage->save();
                $req->product_image_id = $productImage->id;

            }

            // Query Insert Product
            $req->is_sales == null ? $req->is_sales = 0 : false;
            $req->sales_price == null ? $req->sales_price = 0 : false;

            $product = new Product;
            $product->outlet_id = $req->outlet_id;
            $product->product_category_id = $req->product_category_id;
            $product->product_image_id = $req->product_image_id;
            $product->promo_id = $req->promo_id;
            $product->selling_type_id = $req->selling_type_id;
            $product->code = Str::random(6);
            $product->name = $req->name;
            $product->is_sales = $req->is_sales;
            $product->sales_price = $req->sales_price;
            $product->description = $req->description;
            $product->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $product->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Update Product Image
            if ($req->hasFile('product_image')) {

                // Delete Old Image
                $oldImageName = Product::findOrFail($id)->productImage->name;
                if (!$oldImageName == 'dummy-img.png') {
                    unlink(public_path('image/product/' . $oldImageName));
                }

                // Upload Image
                $image = $req->file('product_image');
                $imageName = Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/product'), $imageName);

                // Update Image Name to Database
                $productImage = new ProductImage;
                $productImage->outlet_id = $req->outlet_id;
                $productImage->name = $imageName; 
                $productImage->description = $imageName;
                $productImage->save();
                $req->product_image_id = $productImage->id;

            }

            // Query Update Product
            $product = Product::findOrFail($id);
            $product->outlet_id = $req->outlet_id;
            $product->product_category_id = $req->product_category_id;
            $product->product_image_id = $req->product_image_id;
            $product->promo_id = $req->promo_id;
            $product->code = $req->code;
            $product->name = $req->name;
            $product->is_sales = $req->is_sales;
            $product->sales_price = $req->sales_price;
            $product->description = $req->description;
            $product->selling_type_id = $req->selling_type_id;
            $product->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $product->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Old Image
            $oldImageName = Product::findOrFail($id)->productImage->name;
            // dd($oldImageName);
            if ($oldImageName != 'dummy-img.png') {
                unlink(public_path('image/product/' . $oldImageName));
            }

            // Delete Data on Product Table
            Product::whereId($id)->delete();

            // Delete Data on Inventory Table
            // Inventory::where('product_id', $id)->delete();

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

}
