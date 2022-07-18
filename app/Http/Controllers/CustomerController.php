<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Membership;
use App\Models\OrderDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Rules\EmailUnique;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class CustomerController extends Controller
{

    // validation
    private function validation(Request $req, $id = null)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'email' => ['nullable', 'email:rfc,dns', new EmailUnique($req->outlet_id, new Customer)],
            'name' => 'required|min:3',
            'phone' => 'required|numeric',
            'customer_type_id' => 'nullable',
            'description' => 'nullable',
            'address' => 'nullable',
        ];
        if ($req->customer_type_id != 0 && $req->customer_type_id != '') {
            $rules['customer_type_id'] = 'nullable|exists:App\Models\CustomerType,id';
        }
        if ($id) {
            $rules['email'] = 'nullable|email:rfc,dns|unique:customers,email,' . $id . ',id,deleted_at,NULL';
        }
        return Validator::make($req->all(), $rules, [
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

    // datatable
    public function index(Request $req)
    {
        try {
            $data = Customer::where([
                ['customers.outlet_id', $req->outlet_id],
                ['customers.id', '!=', 1]
            ]);
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            if ($req->has('purpose') && $req->purpose == 'select') {
                $data->doesntHave('membership');
            }
            if ($req->has('excepts') && $req->excepts != '') {
                $data->whereNotIn('customers.id', $req->excepts);
            }
            if ($req->has('customer_type_id') && $req->customer_type_id != '') {
                $data = $data->where('customer_type_id', $req->customer_type_id);
            }
            if ($req->has('loyalFilter') && is_numeric($req->loyalFilter)) {
                if ($req->loyalFilter == 1) {
                    $data = $data->join('payments', 'payments.customer_id', 'customers.id')
                        ->selectRaw('SUM(final_amount) as total_spending, customer_id, customers.*')->groupBy('customer_id')
                        ->orderBy('total_spending', 'DESC')->take(20);
                } else if ($req->loyalFilter == 2) {
                    $data = $data->join('payments', 'payments.customer_id', 'customers.id')
                        ->selectRaw('SUM(final_amount) as total_spending, customer_id, customers.*')->groupBy('customer_id')
                        ->orderBy('total_spending', 'DESC')->take(50);
                } else if ($req->loyalFilter == 3) {
                    $data = $data->join('payments', 'payments.customer_id', 'customers.id')
                        ->selectRaw('SUM(final_amount) as total_spending, customer_id, customers.*')->groupBy('customer_id')
                        ->orderBy('total_spending', 'DESC')->take(100);
                }
            } else {
                $data = $data->orderBy('created_at', 'DESC');
            }
            // Query Data
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->addColumn('is_membership', function ($data) {
                    return $data->membership ? true : false;
                })
                ->addColumn('membership', function ($data) {
                    return $data->membership ? $data->membership->id : false;
                })
                ->addColumn('customer_type_name', function ($data) {
                    return $data->customerType->name ?? '';
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // fetch
    public function fetch(Request $req)
    {
        try {
            $data = Customer::where([
                ['id', '!=', 1],
                ['outlet_id', $req->outlet_id],
                ['name', 'like', "%$req->search%"],
            ])->with('customerType:id,name', 'membership:customer_id,id');
            // get count
            $count = $data->count();
            // paginate
            if ($req->has('paginate') && $req->paginate == "true") {
                $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
                $data = $data->skip($skip)->take($req->limit)->get();
            } else {
                $data = $data->get();
            }
            // Return JSON
            return response()->json([
                'total_row' => $count,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get(Request $req, $id)
    {
        try {
            $data = Customer::with('membership', 'membership.membershipType')->find($id);
            if (!$data) {
                return response()->make('', 204);
            }
            $data->is_customer_type_deleted = $data->customerType != null ? $data->customerType->trashed() : false;
            $data->customer_type_name = $data->customerType->name ?? '';
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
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
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart Total Order
    public function getChartTotalOrder(Request $req, $outletId)
    {
        try {
            // $order = Order::selectRaw('count(*) as count_id, coupon_id, coupon_name',)
            //     ->whereIn('coupon_id', $coupon->pluck('id'))
            //     ->groupBy('coupon_id')
            //     ->get();

            $customer = Payment::where('payments.outlet_id', $outletId);
            $customer = $customer->whereHas('customer', function (Builder $query) {
                $query->where('name', '!=', 'Walk in Customer');
            });


            $customer = $customer->join('customers', 'customers.id', '=', 'customer_id');
            $customer = $customer->selectRaw('COUNT(*) as total_order, customer_id, customers.name')
                ->groupBy('customer_id')->orderBy('total_order', 'DESC')->take(50)->get();

            // $customer = $customer->orderBy('order', 'DESC')->take(50)->get();
            $data = ['value' => [], 'data' => $customer->pluck('total_order'), 'categories' => $customer->pluck('name'), 'customer_id' => $customer->pluck('customer_id')];
            return $data;
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart Shopping Amount
    public function getChartShoppingAmount(Request $req, $outletId)
    {
        try {
            // Query Data
            // $customer = Customer::where('outlet_id', $outletId)->where('name', '!=', 'Walk in Customer');
            // $customer = $customer->orderBy('shopping_amount', 'DESC')->take(50)->get();

            $customer = Payment::where('payments.outlet_id', $outletId);
            $customer = $customer->whereHas('customer', function (Builder $query) {
                $query->where('name', '!=', 'Walk in Customer');
            });


            $customer = $customer->join('customers', 'customers.id', '=', 'customer_id');
            $customer = $customer->selectRaw('SUM(final_amount) as shopping_amount, customer_id, customers.name')
                ->groupBy('customer_id')->orderBy('shopping_amount', 'DESC')->take(50)->get();

            $data = ['value' => [], 'data' => $customer->pluck('shopping_amount'), 'categories' => $customer->pluck('name'), 'customer_id' => $customer->pluck('customer_id')];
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
            $customer = new Customer;
            $customer->outlet_id = $req->outlet_id;
            if ($req->has('customer_type_id') && $req->customer_type_id != 0 && $req->customer_type_id != '') {
                $customer->customer_type_id = $req->customer_type_id;
            }
            $customer->name = $req->name;
            $customer->email = $req->has('email') ? $req->email : '';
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
            return response()->json($e->getMessage(), 500);
        }
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            // update
            $customer = Customer::whereId($id)->first();
            $customer->customer_type_id = $req->has('customer_type_id') && $req->customer_type_id != '' ? $req->customer_type_id : null;
            $customer->name = $req->name;
            $customer->email = $req->has('email') ? $req->email : '';
            $customer->phone = $req->phone;
            $customer->address = $req->has('address') ? $req->address : $customer->address;
            $customer->description = $req->has('description') ? $req->description : $customer->description;
            $customer->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $customer->id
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
                Customer::whereId($id)->delete();
                Membership::where('customer_id', $id)->delete();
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

}
