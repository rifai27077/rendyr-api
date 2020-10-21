<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductMaterial;
use App\Models\ProductXProductMaterial;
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

            $data = Product::all();

            // Filter Selling Type
            if ($req->sellingTypeId) {
                $data = Product::where('selling_type_id', $req->sellingTypeId)->get();
            }

            // Query Data
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                $url = 'product';
                return view('component.action_column', compact('data', 'url'))->render();
            })
            ->addColumn('category_name', function($data) {
                return $data->productCategory->name;
            })
            ->addColumn('selling_type_name', function($data) {
                return $data->sellingType->name;
            })
            ->addColumn('product_image', function($data) {
                return view('component.image', compact('data'));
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
    public function all()
    {
        try {

            // Query Data
            $data = Product::whereHas('inventory', function(Builder $query) {
                $query->where('quantity', '!=', 0);
            })->where('is_sales', 1)->with('productImage', 'productCategory', 'inventory', 'promo')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get All For Sale Official Products Which Has Stock
    public function fetch()
    {
        try {

            // Query Data
            $data = Product::whereHas('inventory', function(Builder $query) {
                $query->where('quantity', '!=', 0);
            })->where('is_sales', 1)->where('selling_type_id', 1)->with('productImage', 'productCategory', 'inventory', 'promo')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get All For Sale Other Products Which Has Stock
    public function fetchOtherProduct()
    {
        try {

            // Query Data
            $data = Product::whereHas('inventory', function(Builder $query) {
                $query->where('quantity', '!=', 0);
            })->where('is_sales', 1)->where('selling_type_id', 2)->with('productImage', 'productCategory', 'inventory', 'promo')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get 1 Row Data - Detail Page
    public function get($id)
    {
        try {
            // Query Data
            $data = Product::findOrFail($id)->load('productImage', 'productCategory', 'promo', 'inventory');

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Select Product Material Pop Up
    public function selectProductMaterial(Request $req)
    {
        try {

            // Query Data
            $data = ProductMaterial::whereDoesntHave('productXProductMaterial', function(Builder $query) use($req) {
                $query->where('product_id', '=', $req->id);
            })->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->removeColumn('id')
                ->editColumn('sales_price', function($data) {
                    return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
                })
                ->addColumn('action', function($data) use($req) {
                    $purpose = 'select';
                    $productId = $req->id;
                    return view('component.product_material_action_column', compact('data', 'purpose', 'productId'))->render();
                })
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get Product Material of this Product
    public function getProductMaterial($id)
    {
        try {

            // Query Data
            $data = ProductXProductMaterial::where('product_id', $id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->removeColumn('id')
                ->addColumn('sales_price', function($data) {
                    return 'Rp ' . number_format($data->productMaterial->sales_price, 0, '.', '.');
                })
                ->addColumn('name', function($data) {
                    return $data->productMaterial->name;
                })
                ->addColumn('description', function($data) {
                    return $data->productMaterial->description;
                })
                ->addColumn('action', function($data) use($id) {
                    $productId = $id;
                    $purpose = 'display';
                    return view('component.product_material_action_column', compact('data', 'productId', 'purpose'))->render();
                })
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get All Order Histories - Detail Page
    public function orderHistory($id)
    {
        try {

            // Query Data
            $data = OrderDetail::with('order')->where('product_id', $id)->get();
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

            // Query Insert Inventory
            $inventory = new Inventory;
            $inventory->outlet_id = $req->outlet_id;
            $inventory->product_id = $product->id;
            $inventory->quantity = 0;
            $inventory->unit_price = 0;
            $inventory->save();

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


    // Store Product Material to `product_x_product_material` Table
    public function storeProductMaterial(Request $req)
    {    
        try {

            // Store Data
            $data = new ProductXProductMaterial;
            $data->outlet_id = 1;
            $data->product_id = $req->product_id;
            $data->product_material_id = $req->product_material_id;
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


    // Delete Product Material in `product_x_product_material` Table
    public function deleteProductMaterial(Request $req)
    {
        try {
            // Delete Data
            ProductXProductMaterial::where([
                ['product_id', $req->product_id],
                ['product_material_id', $req->product_material_id]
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

}
