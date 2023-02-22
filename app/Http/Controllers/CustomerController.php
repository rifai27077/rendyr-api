<?php

namespace App\Http\Controllers;

use App\Helpers\Util;
use App\Models\Customer;
use App\Models\Membership;
use App\Models\Order;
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
        if ($req->has('customer_type_id') && $req->customer_type_id != 0 && $req->customer_type_id != '')
            $rules['customer_type_id'] = 'nullable|exists:App\Models\CustomerType,id';
        if ($id)
            $rules['email'] = 'nullable|email:rfc,dns|unique:customers,email,' . $id . ',id,deleted_at,NULL';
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

    public function testing(Request $req)
    {
        $data = Customer::with(
            'membership:id,outlet_id,customer_id,membership_type_id,registration_date,membership_expired,point_reward,point_claimed,point_balance',
            'membership.membershipType:id,amount,max_amount,is_percent,name',
            'customerType:id,name'
        )
            ->select('customers.*')
            ->where([
                ['customers.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['customers.id', '!=', 1]
            ]);

        //          ->whereNotExists(function ( $query){
        //             $query->select('collection_opt_in.id')->from('collection_opt_in')->
        //                 whereColumn('collection_opt_in.client_id', '=', 'client_vendor_relationship.client_id')-> 
        //                      whereColumn('collection_opt_in.vendor_id', '=', 'client_vendor_relationship.vendor_id');
        //                 })
        //                 ->groupBy('client_vendor_relationship.id')
        //                 ->get();
        $data = $data->leftJoin('memberships', 'memberships.customer_id', 'customers.id')->select('customers.*', 'memberships.*', 'memberships.deleted_at as memberships_deleted_at')
            ->whereNull('memberships.deleted_at');
        // $data = $data->whereNotExists(function ($query){
        //     $query->select('memberships.id')->from('memberships')->whereColumn('memberships.customer_id', '=', 'customers.id');
        // });
        return $data->get();
    }

    // datatable
    public function index(Request $req)
    {
        $data = Customer::with(
            'membership:id,outlet_id,customer_id,membership_type_id,registration_date,membership_expired,point_reward,point_claimed,point_balance',
            'membership.membershipType:id,amount,max_amount,is_percent,name',
            'customerType:id,name'
        )
            ->select('customers.*')
            ->where([
                ['customers.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
                ['customers.id', '!=', 1]
            ]);
        // filter by date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '')
            $data->whereBetween('customers.created_at', [$req->startDate, $req->endDate]);
        // filter excepts
        if ($req->has('excepts') && $req->excepts != '')
            $data->whereNotIn('customers.id', $req->excepts);
        // filter by customer_type_id
        if ($req->has('customer_type_id') && $req->customer_type_id != '')
            $data = $data->where('customers.customer_type_id', $req->customer_type_id);
        // filter by loyality
        if ($req->has('loyalFilter') && is_numeric($req->loyalFilter)) {
            if ($req->loyalFilter == 1)
                $take = 20;
            else if ($req->loyalFilter == 2)
                $take = 50;
            else if ($req->loyalFilter == 3)
                $take = 100;
            $data = $data->join('payments', 'payments.customer_id', 'customers.id')
                ->selectRaw('SUM(final_amount) as total_spending, payments.customer_id, customers.*')
                ->whereNull('payments.deleted_at')
                ->groupBy('payments.customer_id')
                ->orderBy('total_spending', 'DESC')
                ->take($take);
        } else {
            $data = $data->orderBy('customers.created_at', 'DESC');
        }
        // filter customer who don`t have membership
        if ($req->has('purpose') && $req->purpose == 'select')
            $data->doesntHave('membership');
        // return datatables        
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->addColumn('is_membership', function ($data) {
                return $data->membership ? true : false;
            })
            ->addColumn('customer_type_name', function ($data) {
                return $data->customerType->name ?? '';
            })->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $whereArr = [
            ['id', '!=', 1],
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
        ];
        // filter by name
        if ($req->has('search') && $req->search != '')
            array_push($whereArr, ['name', 'like', "%$req->search%"]);
        $data = Customer::where($whereArr)->with(
            'customerType:id,name',
            'membership:id,customer_id,membership_type_id',
            'membership.membershipType:id,amount,max_amount,is_percent,name'
        );
        // get count
        $count = $data->count();
        // paginate
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->orderBy('created_at', 'DESC')
                ->orderBy('name', 'ASC')
                ->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->orderBy('created_at', 'DESC')
                ->orderBy('name', 'ASC')
                ->get();
        }
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = Customer::with('membership', 'membership.membershipType')->find($id);
        if (!$data)
            return response()->make('', 204);
        $data->is_customer_type_deleted = $data->customerType != null ? $data->customerType->trashed() : false;
        $data->customer_type_name = $data->customerType->name ?? '';
        // response
        return response()->json($data);
    }

    // order history
    public function orderHistory($customer_id)
    {
        $data = Payment::has('paymentMethod')->where('customer_id', $customer_id)->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('formated_created_at', function ($data) {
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
    }

    // order detail history
    public function orderDetailHistory(Request $req, $order_id)
    {
        $data = OrderDetail::where('order_id', $order_id)->get();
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
    }

    // chart total order
    public function getChartTotalOrder(Request $req, $outletId)
    {
        $customer = Payment::where('payments.outlet_id', $outletId);
        $customer = $customer->whereHas('customer', function (Builder $query) {
            // $query->where('name', '!=', 'Walk in Customer');
            $query->where('id', '!=', '1')->orWhere('name', '!=', 'Walk in Customer');
        });
        $customer = $customer->join('customers', 'customers.id', '=', 'customer_id')
            ->selectRaw('COUNT(*) as total_order, customer_id, customers.name')
            ->whereNull('customers.deleted_at')
            ->groupBy('customer_id')
            ->orderBy('total_order', 'DESC')
            ->take(50)
            ->get();
        // response
        $data = ['value' => [], 'data' => $customer->pluck('total_order'), 'categories' => $customer->pluck('name'), 'customer_id' => $customer->pluck('customer_id')];
        return $data;
    }

    // chart shopping amount
    public function getChartShoppingAmount(Request $req, $outletId)
    {
        $customer = Payment::where('payments.outlet_id', $outletId);
        $customer = $customer->whereHas('customer', function (Builder $query) {
            // $query->where('name', '!=', 'Walk in Customer');
            $query->where('id', '!=', '1')->orWhere('name', '!=', 'Walk in Customer');
        });
        $customer = $customer->join('customers', 'customers.id', '=', 'customer_id')
            ->selectRaw('SUM(final_amount) as shopping_amount, customer_id, customers.name')
            ->whereNull('customers.deleted_at')
            ->groupBy('customer_id')
            ->orderBy('shopping_amount', 'DESC')
            ->take(50)
            ->get();
        // response
        $data = ['value' => [], 'data' => $customer->pluck('shopping_amount'), 'categories' => $customer->pluck('name'), 'customer_id' => $customer->pluck('customer_id')];
        return $data;
    }

    // store
    public function store(Request $req)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        return DB::transaction(function () use ($req) {
            $customer = new Customer;
            $customer->outlet_id = $req->outlet_id;
            if ($req->has('customer_type_id') && $req->customer_type_id != 0 && $req->customer_type_id != '')
                $customer->customer_type_id = $req->customer_type_id;
            $customer->name = $req->name;
            $customer->phone = $req->phone;
            $customer->email = $req->has('email') ? $req->email : '';
            $customer->address = $req->has('address') ? Util::cleanText($req->address) : '';
            $customer->description = $req->has('description') ? Util::cleanText($req->description) : '';
            $customer->save();
            // update order customer_id
            if ($req->has('order_id')) {
                $order = Order::find($req->order_id);
                if ($order) {
                    $order->customer_type_id = $customer->customer_type_id;
                    $order->customer_id = $customer->id;
                    $order->customer_name = $customer->name;
                    $order->save();
                }
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'name' => $customer->name,
                'id' => $customer->id
            ]);
        });
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        // update
        $customer = Customer::find($id);
        if (!$customer)
            return response()->make('', 204);
        $customer->customer_type_id = $req->has('customer_type_id') && $req->customer_type_id != '' ? $req->customer_type_id : null;
        $customer->name = $req->name;
        $customer->email = $req->has('email') ? $req->email : '';
        $customer->phone = $req->phone;
        if ($req->has('address'))
            $customer->address = Util::cleanText($req->address);
        if ($req->has('description'))
            $customer->description = Util::cleanText($req->description);
        $customer->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $customer->id
        ]);
    }

    // delete
    public function delete($id)
    {
        DB::transaction(function () use ($id) {
            $customer = Customer::find($id);
            if (!$customer)
                return response()->make('', 204);
            $customer->delete();
            $membership = Membership::where('customer_id', $id);
            if ($membership->count() != 0)
                $membership->delete();
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }
}
