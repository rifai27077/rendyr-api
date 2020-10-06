<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{

    // Construktor
    public function __construct()
    {
        
    }


    // Index Page - for Main DataTable Listing
    public function index()
    {
        try {

            // Query Data
            $data = Product::where('selling_type_id', 1)->get();
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                $url = 'product';
                return view('component.action_column', compact('data', 'url'))->render();
            })
            ->addColumn('category_name', function($data) {
                return $data->productCategory->name;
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


    // Get All Data
    public function fetch()
    {
        try {

            // Query Data
            $data = Product::all()->load('productImage', 'productCategory', 'promo');

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Detail Page - for Detail Data
    public function get($id)
    {
        try {
            // Query Data
            $data = Product::findOrFail($id)->load('productImage', 'productCategory', 'promo');

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Detail Page - for Order History DataTable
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


    // Create Page - for Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'product_category_id' => 'required|numeric|exists:App\Models\ProductCategory,id',
            'product_image_id' => 'required|exists:App\Models\ProductImage,id',
            'product_image' => 'nullable|mimes:jpeg,jpg,png|max:3072',
            'promo_id' => 'required',
            'code' => 'required|min:8',
            'name' => 'required|min:3',
            'is_sales' => 'nullable',
            'sales_price' => 'nullable',
            'description' => 'nullable',
        ]);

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

                // Insert Image Name to Database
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
            $product->code = $req->code;
            $product->name = $req->name;
            $product->is_sales = $req->is_sales;
            $product->sales_price = $req->sales_price;
            $product->description = $req->description;
            $product->selling_type_id = 1;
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


    // Update Page - for Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'product_category_id' => 'required|numeric|exists:App\Models\ProductCategory,id',
            'product_image_id' => 'required|exists:App\Models\ProductImage,id',
            'product_image' => 'nullable|mimes:jpeg,jpg,png|max:3072',
            'promo_id' => 'nullable',
            'code' => 'required|min:8',
            'name' => 'required|min:3',
            'is_sales' => 'nullable',
            'sales_price' => 'required',
            'description' => 'nullable',
        ]);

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
            $product->selling_type_id = 1;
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
            if (!$oldImageName == 'dummy-img.png') {
                unlink(public_path('image/product/' . $oldImageName));
            }

            // Delete Data
            $product = Product::findOrFail($id);
            $product->delete();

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
