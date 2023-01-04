<?php

namespace App\Http\Controllers;

use App\Http\Requests\MembershipRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Membership;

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

    // get
    public function get($id)
    {
        $data = Membership::with('membershipType', 'customer')->whereId($id)->first();
        return response()->json($data);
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
