<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Membership;
use App\Models\OrderDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Rules\EmailUnique;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{

    private $rules;

    // Validation
    private function validation($req, $id = null)
    {
        $this->rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'customer_type_id' => 'nullable|exists:App\Models\CustomerType,id',
            'name' => 'required|min:3',
            'email' => 'nullable|email:rfc,dns|unique:customers,email,NULL,id,deleted_at,NULL',
            'description' => 'nullable',
            'address' => 'nullable',
            'phone' => 'required|numeric'
        ];
        if ($id) {
            $this->rules['email'] = 'nullable|email:rfc,dns|unique:customers,email,' . $id . ',id,deleted_at,NULL';
        }
        return Validator::make($req->all(), $this->rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'numeric' => 'Kolom :attibute harus berupa angka',
            'min' => 'Kolom :attribute minimal 3 digit',
            'email' => 'Kolom :attribute harus berupa email',
            'unique' => 'Email sudah terdaftar'
        ], [
            'customer_type_id' => 'tipe pelanggan',
            'name' => 'nama',
            'phone' => 'telepon',
        ]);
    }

    // DataTable Index Page
    public function index(Request $req)
    {
        try {
            $data = Customer::where([
                ['outlet_id', $req->outlet_id],
                ['id', '!=', 1]
            ]);
            if ($req->startDate && $req->endDate) {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            if ($req->purpose == 'select') {
                $data->doesntHave('membership');
            }
            if($req->customer_type_id){
                $data = $data->where('customer_type_id', $req->customer_type_id);
            }
            if (is_numeric($req->loyalFilter)) {
                if ($req->loyalFilter == 1) {
                    $data = $data->orderBy('shopping_amount', 'DESC')->take(20);
                } else if ($req->loyalFilter == 2) {
                    $data = $data->orderBy('shopping_amount', 'DESC')->take(50);
                } else if ($req->loyalFilter == 3) {
                    $data = $data->orderBy('shopping_amount', 'DESC')->take(100);
                }
            } else {
                $data->orderBy('created_at', 'DESC');
            }
            // Query Data
            return DataTables::of($data->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'customer';
                    $outlet_id = $req->outlet_id;
                    $purpose = $req->purpose;
                    if (isset($_GET['purpose']) && $_GET['purpose'] == 'cashier') {     // For Cashier Page
                        $modal = 'customer';
                        return view('component.cashier_modal_table_action_column', compact('data', 'modal', 'outlet_id'))->render();
                    } else {    // For Customer Page
                        return view('component.customer_action_column', compact('data', 'url', 'outlet_id', 'purpose'))->render();
                    }
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->addColumn('is_membership', function ($data) {
                    return $data->membership ? true : false;
                })
                ->addColumn('customer_type_name', function ($data) {
                    return $data->customerType->name ?? '';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Fetch
    public function fetch(Request $req)
    {
        try {
            // Query Data
            $data = Customer::where([
                ['id', '!=', 1],
                ['outlet_id', $req->outlet_id],
                ['name', 'like', "%$req->search%"],
            ])->with('customerType:id,name');
            if ($req->has('paginate') && $req->paginate == "true") {
                $req->page == 1 ? $skip = 0 : $skip = $req->page * $req->limit;
                $data = $data->skip($skip)->take($req->page)->get();
            } else {
                $data = $data->get();
            }
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Detail
    public function get(Request $req, $id)
    {
        try {
            // dd($id);
            // Query Data
            $data = Customer::where([
                ['outlet_id', $req->outlet_id],
                ['id', $id]
            ])->with('customerType:id,name', 'membership', 'membership.membershipType')->first();

            if($data){
                $customerType = CustomerType::whereId($data->customer_type_id)->first();
                $data->customer_type_name = $customerType->name ?? '';
            }
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Order History DataTable
    public function orderHistory($customer_id)
    {
        try {
            // Query Data
            $data = Payment::has('paymentMethod')->where('customer_id', $customer_id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('total_amount', function ($data) {
                    return 'Rp ' . number_format($data->total_amount);
                })
                ->editColumn('coupon_amount', function ($data) {
                    return 'Rp ' . number_format($data->coupon_amount);
                })
                ->addColumn('order_coupon_name', function ($data) {
                    return $data->order->coupon_name;
                })
                ->addColumn('action', function ($data) {
                    return view('component.customer_order_history_action_column', compact('data'))->render();
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Detail Page - for Order Detail History Modal
    public function orderDetailHistory(Request $req, $order_id)
    {
        try {
            // Query Data
            $data = OrderDetail::where('order_id', $req->order_id)->get();
            return DataTables::of($data)
                ->addIndexColumn()

                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('amount', function ($data) {
                    return 'Rp ' . number_format($data->amount);
                })
                ->editColumn('promo_amount', function ($data) {
                    return 'Rp ' . number_format($data->promo_amount);
                })
                ->addColumn('final_amount', function ($data) {
                    return 'Rp ' . number_format($data->total_amount);
                })
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart Total Order
    public function getChartTotalOrder(Request $req, $outletId)
    {
        try {
            // Query Data

            $customer = Customer::where('outlet_id', $outletId)->where('name', '!=', 'Walk in Customer');
            $customer = $customer->orderBy('order', 'DESC')->take(50)->get();

            $data = ['value' => [], 'data' => $customer->pluck('order'), 'categories' => $customer->pluck('name'), 'customer_id' => $customer->pluck('id')];
            return $data;
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
    // Get Chart Shopping Amount
    public function getChartShoppingAmount(Request $req, $outletId)
    {
        try {
            // Query Data

            $customer = Customer::where('outlet_id', $outletId)->where('name', '!=', 'Walk in Customer');
            $customer = $customer->orderBy('shopping_amount', 'DESC')->take(50)->get();

            $data = ['value' => [], 'data' => $customer->pluck('shopping_amount'), 'categories' => $customer->pluck('name'), 'customer_id' => $customer->pluck('id')];
            return $data;
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Create Page - for Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $this->rules['email'] = ['email:rfc,dns', new EmailUnique($req->outlet_id)];
        $validator = $this->validation($req);
        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Berhasil
        try {
            if (!isset($req->customer_type_id)) {
                $req->customer_type_id = 1;
            }
            // Query Insert Data
            $customer = new Customer;
            $customer->outlet_id = $req->outlet_id;
            $customer->customer_type_id = $req->customer_type_id;
            $customer->name = $req->name;
            $customer->email = $req->email;
            $customer->phone = $req->phone;
            $customer->address = $req->has('address') ? $req->address : '';
            $customer->description = $req->has('description') ? $req->description : '';
            $customer->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'name' => $customer->name,
                'id' => $customer->id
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
        $validator = $this->validation($req, $id);
        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Berhasil
        try {
            // Query Update Data
            $customer = Customer::whereId($id)->first();
            $customer->customer_type_id = $req->customer_type_id;
            $customer->name = $req->name;
            $customer->email = $req->email;
            $customer->phone = $req->phone;
            $customer->address = $req->address;
            $customer->description = $req->description;
            $customer->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $customer->id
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
            // Delete Data
            DB::transaction(function () use ($id) {
                Customer::whereId($id)->delete();
                Membership::where('customer_id', $id)->delete();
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
}
