<?php

namespace App\Http\Controllers;

use App\Http\Requests\MembershipRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Membership;
use App\Models\MembershipType;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use League\Fractal\Pagination\IlluminatePaginatorAdapter;

class MembershipController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = Membership::with('membershipType:id,name')->with('customer:id,name,phone')
            ->where('memberships.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data->whereBetween('registration_date', [$req->startDate, $req->endDate]);
        }
        if ($req->has('membership_type_id')) {
            $data->where('membership_type_id', $req->membership_type_id);
        }
        return DataTables::eloquent($data->orderBy('registration_date', 'DESC'))
            ->addIndexColumn()
            ->addColumn('membership_type_name', function ($data) {
                return $data->membershipType->name ?? '';
            })
            ->addColumn('customer_name', function ($data) {
                return $data->customer->name ?? '';
            })
            ->addColumn('customer_phone', function ($data) {
                return $data->customer->phone ?? '';
            })
            ->addColumn('membership_discount_amount', function ($data) {
                // $order = Order::selectRaw('SUM(membership_discount_amount) as total_amount, customer_id')
                //     ->where('customer_id', $data->customer_id)->where('workstate_id', 2)
                //     ->get();
                //     dd($order);

                // $order = Order::where('customer_id', $data->customer_id)->where('workstate_id', 2)->selectRaw('SUM(membership_discount_amount) as total_amount, customer_id');
                return '';
            })
            ->editColumn('registration_date', function ($data) {
                return date('d-m-Y', strtotime($data->registration_date));
            })
            ->orderColumn('customer_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('customer.name', $order);
            })
            ->orderColumn('membership_type_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('membershipType.name', $order);
            })
            ->orderColumn('registration_date', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('registration_date', $order);
            })
            ->orderColumn('point_balance', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('point_balance', $order);
            })
            ->make(true);
    }

    // store
    public function store(MembershipRequest $req)
    {
        foreach ($req->customers as $value) {
            $membership = new Membership;
            $membership->outlet_id = $req->outlet_id;
            $membership->customer_id = $value;
            $membership->membership_type_id = $req->membership_type_id;
            $membership->registration_date = $req->registration_date;
            $membership->membership_expired = date('Y-m-d', strtotime(date('Y-m-d') . ' + 5 years'));
            $membership->save();
        }
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Keanggotaan!',
        ]);
    }

    // claim point
    public function claimPoint(Request $req, $id)
    {
        $membership = Membership::whereId($id)->first();
        $membership->point_claimed = $membership->point_claim + $req->point_claim;
        $membership->point_balance = $membership->point_balance - $req->point_claim;
        $membership->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengklaim Poin!',
        ]);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = Membership::with('membershipType:id,name')->with('customer:id,name,phone')
            ->where('memberships.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);

        if ($req->has('membership_type_id')) {
            $data->where('membership_type_id', $req->membership_type_id);
        }
        $data = $data->get();
        return response()->json($data);
    }

    // fetch
    public function getPagination(Request $req)
    {
        $queryParams = array_diff_key($_GET, array_flip(['page']));
        $pageSize = $req->input('page_size');

        $data = Membership::with('membershipType:id,name')->with('customer:id,name,phone')
            ->where('memberships.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);

        if ($req->has('membership_type_id')) {
            $data->where('membership_type_id', $req->membership_type_id);
        }

        $data = $data->paginate($pageSize);
        $data = $data->appends($queryParams);
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = Membership::with('membershipType', 'customer')->whereId($id)->first();
        return response()->json($data);
    }

    // chart
    public function getChartQuantity(Request $req, $outletId)
    {
        $membershipType = MembershipType::where('outlet_id', $outletId)->get();
        $order = Order::selectRaw('count(*) as count_id, coupon_id, membership_type_name')
            ->whereIn('membership_type_id', $membershipType->pluck('id'))->where('workstate_id', 2)
            ->groupBy('membership_type_id')
            ->get();
        $data = ['value' => [], 'data' => $order->pluck('count_id', 'membership_type_id'), 'categories' => $membershipType->pluck('name'), 'membership_type_id' => $membershipType->pluck('id')];
        // response
        return $data;
    }

    // chart amount
    public function getChartPrice(Request $req, $outletId)
    {
        $coupon = MembershipType::where('outlet_id', $outletId)->get();
        $order = Order::selectRaw('SUM(membership_type_amount) as total_amount, membership_type_name, membership_type_id')
            ->whereIn('membership_type_id', $coupon->pluck('id'))->where('workstate_id', 2)
            ->groupBy('membership_type_id')
            ->get();
        $data = ['value' => [], 'data' => $order->pluck('total_amount', 'membership_type_id'), 'categories' => $coupon->pluck('name'), 'membership_type_id' => $coupon->pluck('id')];
        // response
        return $data;
    }

    // delete
    public function delete($id)
    {
        $data = Membership::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->delete();
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Member!'
        ]);
    }
}
