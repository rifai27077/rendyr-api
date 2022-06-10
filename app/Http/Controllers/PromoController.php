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

    // validation
    private function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'promo_type_id' => 'nullable|numeric',
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_percent' => 'required|numeric',
            'amount' => 'required',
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

    // get datatable
    public function datatable(Request $req)
    {
        $data = Promo::where([
            ['id', '!=', 1],
            ['outlet_id', $req->outlet_id]
        ])->orderBy('end_date', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('promo_type_name', function ($data) {
                if ($data->promoType) {
                    return $data->promoType->name ?? '-';
                } else {
                    return '-';
                }
            })
            ->editColumn('valid_date', function ($data) {
                return date('d-m-Y', strtotime($data->start_date)) . " s/d " . date('d-m-Y', strtotime($data->end_date));
            })
            ->editColumn('display_amount', function ($data) {
                if ($data->is_percent == 1) {
                    return ($data->amount * 100) . '%';
                } else {
                    return 'Rp ' . number_format($data->amount, 0, null, '.');
                }
            })
            ->editColumn('is_expired', function ($data) {
                $endDate = date('Y-m-d', strtotime($data->end_date));
                $now = date('Y-m-d');
                if ($endDate < $now) {
                    return 1;
                }
                return 0;
            })
            ->orderColumn('name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('name', $order);
            })
            ->orderColumn('display_amount', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('amount', $order);
            })
            ->orderColumn('valid_date', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('end_date', $order);
            })
            ->filter(function ($query) use ($req) {
                if ($req->search) {
                    $query->where('name', 'like', "%$req->search%");
                }
                if ($req->startDate && $req->endDate) {
                    $query->whereDate('start_date', '>=', $req->startDate)
                        ->whereDate('end_date', '<=', $req->endDate);
                }
            }, true)
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = Promo::where('outlet_id', $req->outlet_id)->get();
        return response()->json($data);
    }

    // get
    public function get(Request $req, $id)
    {
        try {
            // Query Data
            $data = Promo::with('promoType')->find($id);
            if (!$data) {
                return response()->make('', 204);
            }
            $data->start_date_ymd = date('Y-m-d', strtotime($data->start_date));
            $data->end_date_ymd = date('Y-m-d', strtotime($data->end_date));
            if ($data->promoType) {
                $data->is_promo_type_deleted = $data->promoType->trashed();
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // product using this promo
    public function detail(Request $req, $id)
    {
        // Query Data
        $data = Product::has('productCategory')->where('promo_id', $id)->orderBy('name');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('display_sales_price', function ($data) {
                return 'Rp ' . number_format($data->sales_price, 0, '.', '.');
            })
            ->editColumn('category_name', function ($data) {
                return $data->productCategory->name ?? '-';
            })
            ->orderColumn('DT_RowIndex', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('id', $order);
            })
            ->orderColumn('name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('name', $order);
            })
            ->orderColumn('category_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('category_name', $order);
            })
            ->orderColumn('display_sales_price', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('sales_price', $order);
            })
            ->filter(function ($query) use ($req) {
                if ($req->search) {
                    $query->where('name', 'like', "%$req->search%");
                }
            }, true)
            ->make(true);
    }

    // chart
    public function getChartOrder(Request $req, $outletId)
    {
        try {
            // Query Data
            $promo = Promo::where('outlet_id', $outletId)->where('name', '!=', 'Tidak Ada Promo')->get();

            $order = OrderDetail::selectRaw('count(*) as count_id, promo_id')
                ->whereIn('promo_id', $promo->pluck('id'))
                ->groupBy('promo_id')
                ->get();

            $data = ['value' => [], 'data' => $order->pluck('count_id', 'promo_id'), 'categories' => $promo->pluck('name'), 'promo_id' => $promo->pluck('id')];
            return $data;
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // chart
    public function getChartPrice(Request $req, $outletId)
    {
        try {
            // Query Data
            $promo = Promo::where('outlet_id', $outletId)->where('name', '!=', 'Tidak Ada Promo')->get();
            $order = OrderDetail::selectRaw('SUM(promo_amount) as total_amount, promo_id')
                ->whereIn('promo_id', $promo->pluck('id'))
                ->groupBy('promo_id')
                ->get();

            $data = ['value' => [], 'data' => $order->pluck('total_amount', 'promo_id'), 'categories' => $promo->pluck('name'), 'promo_id' => $promo->pluck('id')];
            return $data;
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // store
    public function store(Request $req)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            // insert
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
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $promo->id,
                'name' => $promo->name
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            // update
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
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $promo->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // delete
    public function delete($id)
    {
        try {
            DB::transaction(function () use ($id) {
                // Delete Data
                Promo::whereId($id)->delete();
                // Update Product with this promo_id
                Product::where('promo_id', $id)->update([
                    'promo_id' => null
                ]);
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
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
