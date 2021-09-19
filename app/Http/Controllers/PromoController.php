<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{

    // Validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'promo_type_id' => 'nullable|numeric|exists:App\Models\PromoType,id',
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_percent' => 'required|numeric',
            'amount' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'after' => 'Kolom :attriubute harus sesudah tanggal berlaku'
        ], [
            'promo_type_id' => 'tipe promo',
            'name' => 'nama',
            'amount' => 'jumlah potongan',
            'is_percent' => 'tipe potongan',
            'start_date' => 'tanggal berlaku',
            'end_date' => 'tanggal kadaluarsa'
        ]);
    }


    // Get All Data
    public function index(Request $req)
    {
        try {
            $data = Promo::where([
                ['id', '!=', 1],
                ['outlet_id', $req->outlet_id]
            ]);
            // Filter start_date & end_date
            if ($req->startDate && $req->endDate) {
                $data->where('start_date', '>=', $req->startDate)->where('end_date', '<=', $req->endDate);
            }
            // Query Data
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'promo';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('promo_type_name', function ($data) {
                    if ($data->promoType) {
                        return $data->promoType->name;
                    } else {
                        return '';
                    }
                })
                ->editColumn('amount', function ($data) {
                    if ($data->is_percent == 1) {
                        return ($data->amount * 100) . '%';
                    } else {
                        return 'Rp ' . number_format($data->amount, 0, null, '.');
                    }
                })
                ->editColumn('start_date', function ($data) {
                    return date('d-m-Y', strtotime($data->start_date));
                })
                ->editColumn('end_date', function ($data) {
                    return date('d-m-Y', strtotime($data->end_date));
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Data
    public function fetch(Request $req)
    {
        try {
            // Query Data
            $data = Promo::where('outlet_id', $req->outlet_id)->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Data
    public function get(Request $req, $id)
    {
        try {
            // Query Data
            $data = Promo::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->with('promoType')->first();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Detail
    public function detail(Request $req, $id)
    {
        try {
            // Query Data
            $data = Product::has('productCategory')->where('promo_id', $id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('product_image', function ($data) use ($req) {
                    $image = $req->getSchemeAndHttpHost() . '/image/product/' . $data->image;
                    return view('component.image_column', compact('data', 'image'));
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Chart
    public function getChartOrder(Request $req, $outletId)
    {
        try {
            // Query Data
            $promo = Promo::where('outlet_id', $outletId)->where('name', '!=', 'Tidak Ada Promo')->get();

            $order = OrderDetail::selectRaw('count(*) as count_id, promo_id')
                    ->whereIn('promo_id', $promo->pluck('id'))
                    ->groupBy('promo_id')
                    ->get();

            $data = ['value' => [],'data' => $order->pluck('count_id', 'promo_id'), 'categories' => $promo->pluck('name'), 'promo_id' => $promo->pluck('id')];
            return $data;
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Chart
    public function getChartPrice(Request $req, $outletId)
    {
        try {
            // Query Data
            $promo = Promo::where('outlet_id', $outletId)->where('name', '!=', 'Tidak Ada Promo')->get();
            $order = OrderDetail::selectRaw('SUM(promo_amount) as total_amount, promo_id')
                    ->whereIn('promo_id', $promo->pluck('id'))
                    ->groupBy('promo_id')
                    ->get();

            $data = ['value' => [],'data' => $order->pluck('total_amount', 'promo_id'), 'categories' => $promo->pluck('name'), 'promo_id' => $promo->pluck('id')];
            return $data;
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
            // Query Insert Data
            $promo = new Promo;
            $promo->outlet_id = $req->outlet_id;
            $promo->promo_type_id = $req->promo_type_id;
            $promo->name = $req->name;
            $promo->is_percent = $req->is_percent;
            if ($req->is_percent == 1) {
                $promoAmount = ($req->amount / 100);
            } else {
                $promoAmount = str_replace(['.', ','], ['', ''], $req->amount);
            }
            $promo->amount = $promoAmount;
            $promo->description = $req->description;
            $promo->start_date = $req->start_date;
            $promo->end_date = $req->end_date;
            $promo->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $promo->id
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
            // Query Update Data
            $promo = Promo::whereId($id)->first();
            $promo->outlet_id = $req->outlet_id;
            $promo->promo_type_id = $req->promo_type_id;
            $promo->name = $req->name;
            $promo->is_percent = $req->is_percent;
            if ($req->is_percent == 1) {
                $promoAmount = ($req->amount / 100);
            } else {
                $promoAmount = str_replace(['.', ','], ['', ''], $req->amount);
            }
            $promo->amount = $promoAmount;
            $promo->description = $req->description;
            $promo->start_date = $req->start_date;
            $promo->end_date = $req->end_date;
            $promo->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $promo->id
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
            DB::transaction(function () use ($id) {
                // Delete Data
                Promo::whereId($id)->delete();
                // Update Product with this promo_id
                Product::where('promo_id', $id)->update([
                    'promo_id' => 1
                ]);
            });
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

    // Add Product to Promo
    public function addProduct(Request $req, $id)
    {
        try {
            $products = json_decode($req->products_id, true);
            foreach ($products as $value) {
                $product = Product::find($value['id']);
                $product->promo_id = $id;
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

    // Remove Product from Promo
    public function removeProduct(Request $req, $id)
    {
        try {
            $product = Product::find($req->product_id);
            $product->promo_id = null;
            $product->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Produk!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
