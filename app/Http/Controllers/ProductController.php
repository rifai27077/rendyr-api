<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use App\Models\ProductMaterial;
use App\Models\Inventory;
use App\Models\ProductXProductMaterial;

class ProductController extends Controller
{

    private $rules;

    // Construktor
    public function __construct(Request $req)
    {        
        $this->rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'product_category_id' => 'required|numeric|exists:App\Models\ProductCategory,id',
            'promo_id' => 'nullable|exists:App\Models\Promo,id',
            'selling_type_id' => 'required|exists:App\Models\SellingType,id',
            'code' => 'nullable|unique:products,code,NULL,id,deleted_at,NULL',
            'product_image' => 'nullable|mimes:jpeg,jpg,png|max:3072',
            'name' => 'required|min:3',
            'expired_date' => 'nullable',
            'is_sales' => 'nullable',
            'is_retail' => 'nullable',            
            'sales_price' => Rule::requiredIf($req->is_sales == 1),
            'unit_price' => Rule::requiredIf($req->is_retail == 1),
            'description' => 'nullable',
        ];
    }

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), $this->rules);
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
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'product';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('selling_type_name', function ($data) {
                    return $data->sellingType->name;
                })
                ->addColumn('product_image', function ($data) use ($req) {
                    $image = $req->getSchemeAndHttpHost() . '/image/product/' . $data->image;
                    return view('component.image_column', compact('image'));
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('sales_price', function ($data) {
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
            $data = Product::whereHas('inventory', function (Builder $query) {
                $query->where('quantity', '!=', 0);
            })->where([
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1]
            ])->with('productCategory', 'inventory', 'promo')->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
    

    // Get All For Sale Official Products Which Has Stock - Cashier Page
    public function fetch(Request $req)
    {
        try {
            // Query Data
            $data = Product::has('productXProductMaterials')->has('productCategory')->where([
                ['outlet_id', $req->outlet_id],
                ['selling_type_id', 1],
                ['is_sales', 1]
            ]);

            // Filter Category
            if ($req->categoryId != null && $req->categoryId != 'all') {
                $data->where('product_category_id', $req->categoryId);
            }

            // Search
            if ($req->search != null) {
                $data->where([
                    ['outlet_id', $req->outlet_id],
                    ['is_sales', 1],
                    ['selling_type_id', 1],
                    ['name', 'like', "%$req->search%"]
                ])
                ->orWhere([
                    ['outlet_id', $req->outlet_id],
                    ['is_sales', 1],
                    ['selling_type_id', 1],
                    ['code', 'like', "%$req->search%"]
                ]);
            }

            $data = $data->with('promo:id,amount,is_percent,end_date')->get();

            $data->transform(function ($item) {
                $arr = [];
                $isExpired = false;
                $expiredDate = null;
                $manageStock = false;
                foreach ($item->productXProductMaterials as $productXProductMaterial) {
                    if ($productXProductMaterial->productMaterial->maintain_stock == 1) {
                        $manageStock = true;
                        $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                        array_push($arr, $stock);
                    }
                    $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;                    
                    if ($currentExpiredDate != null) {
                        $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                        $isExpired = true;
                    }
                }
                if (date('Y-m-d') > date('Y-m-d', strtotime($item->promo->end_date))) {
                    $promoExpired = true;
                    $item->promo->amount = 0;
                } else {
                    $promoExpired = false;
                }
                $item['is_promo_expired'] = $promoExpired;
                $item['is_expired'] = $isExpired;
                $item['manage_stock'] = $manageStock;
                $item['expired_date'] = round((strtotime($expiredDate) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                if ($manageStock) {
                    $item['stock'] = min($arr);
                }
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
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'other-transaction';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.other_transaction_action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price, null, null, '.');
                })
                ->addColumn('stock', function ($data) {
                    return $data->productXProductMaterials[0]->productMaterial->inventory->quantity . ' ' . $data->productXProductMaterials[0]->productMaterial->uom->name;
                })
                ->editColumn('created_at', function ($data) {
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


    // Get All For Sale Other Products Which Has Stock - Other Transaction Page
    public function fetchOtherProduct(Request $req)
    {
        try {

            $where = [
                ['outlet_id', $req->outlet_id],
                ['is_sales', 1],
                ['selling_type_id', 2],
                ['name', 'like', "%$req->search%"],
            ];

            // If Filter Category
            if ($req->product_category_id != null) {
                array_push($where, ['product_category_id', $req->product_category_id]);
            }

            // Query Data
            $data = Product::where($where)->with('productCategory', 'promo')->get();
            $data->transform(function ($item) {
                $arr = [];
                $isExpired = false;
                $expiredDate = null;
                $manageStock = false;
                foreach ($item->productXProductMaterials as $productXProductMaterial) {
                    if ($productXProductMaterial->productMaterial->maintain_stock == 1) {
                        $manageStock = true;
                        $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                        array_push($arr, $stock);
                    }
                    $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;                    
                    if ($currentExpiredDate != null) {
                        $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                        $isExpired = true;
                    }
                }
                if (date('Y-m-d') > date('Y-m-d', strtotime($item->promo->end_date))) {
                    $promoExpired = true;
                    $item->promo->amount = 0;
                } else {
                    $promoExpired = false;
                }
                $item['is_promo_expired'] = $promoExpired;
                $item['is_expired'] = $isExpired;
                $item['manage_stock'] = $manageStock;
                $item['expired_date'] = round((strtotime($expiredDate) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
                $item['stock'] = min($arr);
                if ($manageStock) {
                    $item['stock'] = min($arr);
                }
                return $item;
            });

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get 1 Row Data - Master Data
    public function getForMaster(Request $req, $id)
    {
        try {
            // Query Data
            $data = Product::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->with('productCategory', 'promo', 'productXProductMaterials.productMaterial.inventory', 'productXProductMaterials.productMaterial')->first();    
            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {
    
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get 1 Row Data - General Use
    public function get(Request $req, $id)
    {
        try {
            // Query Data
            $data = Product::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->with('productCategory', 'promo', 'productXProductMaterials.productMaterial.inventory')->get();
            $data->transform(function ($item) {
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
                    return 'Rp ' . number_format($data->amount);
                })
                ->addColumn('order_total_amount', function ($data) {
                    return 'Rp ' . number_format($data->total_amount);
                })
                ->editColumn('created_at', function ($data) {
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
        if (!isset($req->maintain_stock)) {
            $req->maintain_stock = 0;
            $req->is_retail = 1;
        }

        if ($req->unit_price == "") {
            $req->unit_price = 0;
        }

        // Validasi Data
        $this->rules['selling_type_id'] = [Rule::requiredIf($req->type == 0), 'exists:App\Models\SellingType,id'];
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Product Image
            if ($req->promo_id == 0) {
                $req->promo_id = 1;
            }
            $imageName = 'dummy-img.png';
            if ($req->hasFile('product_image')) {
                // Upload Image
                $image = $req->file('product_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/product'), $imageName);
            }

            // Query Insert Product
            $req->is_sales == null ? $req->is_sales = 0 : false;
            $req->sales_price == null ? $req->sales_price = 0 : false;

            $product = new Product;
            $product->outlet_id = $req->outlet_id;
            $product->product_category_id = $req->product_category_id;
            if (!isset($req->selling_type_id)) {
                $req->selling_type_id = 1;
            }
            if ($req->selling_type_id == 2) {
                $req->promo_id = 1;
            }
            $product->selling_type_id = $req->selling_type_id;
            $product->promo_id = $req->promo_id;
            if ($req->type == 1) {
                $req->code = '';
            }
            $product->is_service = $req->type;
            $product->code = $req->code;
            $product->image = $imageName;
            $product->name = $req->name;
            $product->is_sales = $req->is_sales;
            if (!isset($req->is_retail)) {
                $req->is_retail = 0;
            }
            $product->is_retail = $req->is_retail;
            $product->sales_price = str_replace(['.', ','], ['', ''], $req->sales_price);
            $product->description = $req->description;
            $product->save();            

            // Insert Table Product_materials
            if ($req->is_retail == 1 || $req->maintain_stock == 0) {
                $material = new ProductMaterial;
                $material->outlet_id = $req->outlet_id;
                $material->uom_id = 4;
                $material->name = $req->name;
                $material->description = $req->description;
                if ($req->expired_date != null) {
                    $material->expired_date = $req->expired_date;
                }
                $material->maintain_stock = $req->maintain_stock;
                $material->save();

                $inventory = new Inventory;
                $inventory->outlet_id = $req->outlet_id;
                $inventory->uom_id = 4;
                $inventory->product_material_id = $material->id;
                if ($req->type == 1) {
                    $req->unit_price = 0;
                }
                $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);
                $inventory->save();
            }

            if ($req->is_retail == 1) {
                $data = new ProductXProductMaterial;
                $data->outlet_id = $req->outlet_id;
                $data->product_id = $product->id;
                $data->quantity = 1;
                $data->total_unit_price = (str_replace(['.', ','], ['', ''], $req->unit_price) * $data->quantity);
                $data->product_material_id = $material->id;
                $data->save();                
            }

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
        $this->rules['code'] = 'nullable|unique:products,code,' . $id;
        $this->rules['selling_type_id'] = 'nullable';
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {
            // Query Update Product Image
            $imageName = Product::findOrFail($id)->image;
            if ($req->hasFile('product_image')) {

                // Delete Old Image
                $oldImageName = Product::findOrFail($id)->image;
                if (!$oldImageName == 'dummy-img.png') {
                    unlink(public_path('image/product/' . $oldImageName));
                }

                // Upload Image
                $image = $req->file('product_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/product'), $imageName);

            }

            if ($req->promo_id == 0) {
                $req->promo_id = 1;
            }
            // Query Update Product
            $product = Product::findOrFail($id);
            $product->outlet_id = $req->outlet_id;
            $product->product_category_id = $req->product_category_id;
            if ($req->selling_type_id == 2) {
                $req->promo_id = 1;
            }
            $product->promo_id = $req->promo_id;
            $product->code = $req->code;
            $product->name = $req->name;
            $product->image = $imageName;
            $product->is_sales = $req->is_sales;
            $product->sales_price = str_replace(['.', ','], ['', ''], $req->sales_price);
            $product->description = $req->description;
            $product->save();
            if ($product->is_retail == 1) {
                // Update Product Material
                $materialId = ProductXProductMaterial::where('product_id', $product->id)->first()->product_material_id;
                $material = ProductMaterial::whereId($materialId)->first();
                $material->name = $product->name;
                if ($material->expired_date != '') {
                    $material->expired_date = $req->expired_date;
                }
                $material->save();

                // Update Inventory
                if ($material->maintain_stock == 1) {
                    $inventory = Inventory::where('product_material_id', $materialId)->first();
                    $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price);;
                    $inventory->save();
                }
            }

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
            $oldImageName = Product::findOrFail($id)->image;
            if ($oldImageName != 'dummy-img.png') {
                if (file_exists(public_path('image/product/' . $oldImageName))) {
                    unlink(public_path('image/product/' . $oldImageName));
                }
            }

            // Delete Data on Product Table
            $product = Product::whereId($id)->first();
            
            $productXProductMaterial = ProductXProductMaterial::where('product_id', $id);
            
            // Delete Product Material if retail
            if ($product->is_retail == 1) {
                $materialId = $productXProductMaterial->first()->product_material_id;
                ProductMaterial::whereId($materialId)->delete();
            }

            // Delete ProductXProductMaterial Data
            if ($productXProductMaterial->count() != 0) {
                $productXProductMaterial->delete();
            }

            // Delete Product Data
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
