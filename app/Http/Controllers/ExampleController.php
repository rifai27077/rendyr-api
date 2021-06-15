<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\ProductXBundle;
use App\Models\ProductXProductMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ExampleController extends Controller
{

    private $rules, $messages, $attributes;

    // Validation
    public function validation(Request $req, $id = null)
    {
        $this->rules = [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'product_category_id' => 'required|exists:App\Models\ProductCategory,id',
            'code' => 'nullable|unique:products,code,NULL,id,deleted_at,NULL',
            'product_image' => 'nullable|mimes:jpeg,jpg,png|max:512',
            'name' => 'required|max:255',
            'sales_price' => 'required',
            'unit_price' => 'nullable',
            'expired_date' => 'nullable',
            'description' => 'nullable',
        ];
        $this->messages = [
            '*.required' => 'Kolom :attribute tidak boleh kosong',
            'product_image.mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'product_image.max' => ':Ukuran maksimal :attribute 512Kb',
        ];
        $this->attributes = [
            'outlet_id' => 'Outlet',
            'name' => 'Nama',
            'product_category_id' => 'Kategori',
            'code' => 'Kode Barcode',
            'product_image' => 'Gambar',
            'sales_price' => 'Harga Jual',
        ];
        if ($id) {
            $this->rules['code'] = 'nullable|unique:products,code,' . $id . ',id,deleted_at,NULL';
        }
        return Validator::make($req->all(), $this->rules, $this->messages, $this->attributes);
    }

    // DataTable
    public function dataTable(Request $req)
    {
        try {

            $data = Product::has('productCategory')->where('outlet_id', $req->outlet_id);
            if ($req->sellingTypeId) {
                $data->where('selling_type_id', $req->sellingTypeId);
            }
            // Query Data
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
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
                    return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get
    public function get(Request $req, $id)
    {
        try {
            $data = Product::find($id);
            if (!$data) return response()->json([], 201);
            $data = $data->get()->transform(function (Product $item) {
                $selectedProductId = [];
                $selectedBundle = [];
                foreach ($item->parentProductBundle as $index => $value) {
                    array_push($selectedProductId, $value->id);
                    array_push($selectedBundle, [
                        $index + 1, $value->content_product_name, $value->quantity . " Pcs", null, $value->id
                    ]);
                }
                $item['selected_product_id'] = $selectedProductId;
                $item['selected_bundle'] = $selectedBundle;
                $item['expired_date'] = $item->productXProductMaterials->first()->productMaterial->expired_date ?? date('Y-m-d');
                $item['unit_price'] = $item->productXProductMaterials->first()->productMaterial->inventory->unit_price ?? 0;
                $item['product_category_name'] = $item->productCategory->name ?? '';
                return $item;
            });
            return response()->json($data[0], 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $product = DB::transaction(function () use ($req) {
                $product = new Product();
                // Upload Image
                $imageName = 'default-product.svg';
                if ($req->hasFile('product_image')) {
                    $image = $req->file('product_image');
                    $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('image/product'), $imageName);
                }
                $product->outlet_id = $req->outlet_id;
                $product->is_service = $req->type;
                $product->selling_type_id = 1;
                $product->product_category_id = $req->product_category_id;
                $product->code = $req->code;
                $product->name = $req->name;
                $product->image = $imageName;
                $product->is_sales = 1;
                $product->is_bundle = $req->is_bundle ?? 0;
                $product->is_retail = 1;
                $product->maintain_stock = $req->maintain_stock ?? 0;
                $product->sales_price = str_replace(['.', ','], ['', ''], $req->sales_price);
                $product->description = $req->description;
                $product->save();
                if ($product->is_retail == 1) {
                    // Insert ProductMaterial
                    $material = new ProductMaterial();
                    $material->outlet_id = $req->outlet_id;
                    $material->uom_id = 4;
                    $material->name = $req->name;
                    $material->description = $req->description;
                    $material->expired_date = $req->expired_date ?? date('Y-m-d');
                    $material->save();
                    // Insert Inventory
                    $inventory = new Inventory();
                    $inventory->outlet_id = $req->outlet_id;
                    $inventory->uom_id = 4;
                    $inventory->product_material_id = $material->id;
                    $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price != "" ? $req->unit_price : $product->sales_price);
                    $inventory->save();
                    // Insert ProductXProductMaterial
                    $productXProductMaterial = new ProductXProductMaterial();
                    $productXProductMaterial->outlet_id = $req->outlet_id;
                    $productXProductMaterial->product_id = $product->id;
                    $productXProductMaterial->product_material_id = $material->id;
                    $productXProductMaterial->quantity = 1;
                    $productXProductMaterial->total_unit_price = ($inventory->unit_price * $productXProductMaterial->quantity);
                    $productXProductMaterial->save();
                }
                if ($product->is_bundle == 1) {
                    // Insert ProductXBundle
                    $bundleData = json_decode($req->bundle_data);
                    foreach ($bundleData as $data) {
                        $productXBundle = new ProductXBundle();
                        $productXBundle->outlet_id = $req->outlet_id;
                        $productXBundle->parent_product_id = $product->id;
                        $productXBundle->content_product_id = $data[4];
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
                'message' => 'Berhasil Menambah Produk!',
                'id' => $product->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update
    public function update(Request $req, $id)
    {
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $product = DB::transaction(function () use ($req, $id) {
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
                $product->selling_type_id = 1;
                $product->product_category_id = $req->product_category_id;
                $product->code = $req->code;
                $product->name = $req->name;
                $product->is_sales = 1;
                $product->is_bundle = $req->is_bundle ?? 0;
                $product->is_retail = 1;
                $product->maintain_stock = $req->maintain_stock ?? 0;
                $product->sales_price = str_replace(['.', ','], ['', ''], $req->sales_price);
                $product->description = $req->description;
                $product->save();
                if ($product->is_retail == 1) {
                    $productXProductMaterial = ProductXProductMaterial::where('product_id', $product->id)->first();
                    // Delete Old ProductMaterial
                    ProductMaterial::whereId($productXProductMaterial->product_material_id)->forceDelete();
                    // Insert ProductMaterial
                    $material = new ProductMaterial();
                    $material->outlet_id = $req->outlet_id;
                    $material->uom_id = 4;
                    $material->name = $req->name;
                    $material->description = $req->description;
                    $material->expired_date = $req->expired_date ?? date('Y-m-d');
                    $material->save();
                    // Delete Old Inventory
                    Inventory::where('product_material_id', $productXProductMaterial->product_material_id)->forceDelete();
                    // Insert Inventory
                    $inventory = new Inventory();
                    $inventory->outlet_id = $req->outlet_id;
                    $inventory->uom_id = 4;
                    $inventory->product_material_id = $material->id;
                    $inventory->unit_price = str_replace(['.', ','], ['', ''], $req->unit_price != "" ? $req->unit_price : $product->sales_price);
                    $inventory->save();
                    // Delete Old ProductXProductMaterial
                    $productXProductMaterial->forceDelete();
                    // Insert ProductXProductMaterial
                    $productXProductMaterial = new ProductXProductMaterial();
                    $productXProductMaterial->outlet_id = $req->outlet_id;
                    $productXProductMaterial->product_id = $product->id;
                    $productXProductMaterial->product_material_id = $material->id;
                    $productXProductMaterial->quantity = 1;
                    $productXProductMaterial->total_unit_price = ($inventory->unit_price * $productXProductMaterial->quantity);
                    $productXProductMaterial->save();
                }
                if ($product->is_bundle == 1) {
                    // Delete Old ProductXBundle
                    ProductXBundle::where('parent_product_id', $id)->forceDelete();
                    // Insert ProductXBundle
                    $bundleData = json_decode($req->bundle_data);
                    foreach ($bundleData as $data) {
                        $productXBundle = new ProductXBundle();
                        $productXBundle->outlet_id = $req->outlet_id;
                        $productXBundle->parent_product_id = $product->id;
                        $productXBundle->content_product_id = $data[4];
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
                'id' => $product->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
