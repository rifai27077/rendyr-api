<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\MembershipTypeRequest;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Membership;
use App\Models\MembershipType;

class MembershipTypeController extends Controller
{

    // datatable
    public function datatable(Request $req)
    {
        $data = MembershipType::where([
            ['outlet_id', $req->outlet_id],
        ])->orWhere('id', 1);
        $item = DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('total_member', function ($data) use($req){
                // dd($req);
                // $teset = Membership::where('outlet_id', $req->outlet_id)->where('membership_type_id', $data->id)->count();
                // dd($teset, $data->outlet_id, $data->id);
                return Membership::where('outlet_id', $req->outlet_id)->where('membership_type_id', $data->id)->count();
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('display_amount', function ($data) {
                $coupon = ($data->amount * 100) . '%';
                $data->is_percent != 1 ? $coupon = 'Rp ' . number_format($data->amount, 0, null, '.') : false;
                return $coupon;
            })
            ->orderColumn('name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('name', $order);
            })
            ->orderColumn('display_amount', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('amount', $order);
            })
            ->filter(function ($query) use ($req) {
                if ($req->has('search') && $req->search != '') {
                    $query->where('name', 'like', "%$req->search%");
                }
            }, true)
            ->make(true);

        return $item;
    }

    // fetch
    public function fetch(Request $req)
    {
        $whereArr = [['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]];

        $data = MembershipType::where($whereArr)->get();
        return response()->json($data);
    }

    public function get(Request $req, $id)
    {
        // Query Data
        $data = MembershipType::where([
            ['id', $id],
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
        ])->first();
        if (!$data)
            return response()->make('', 204);
        // response
        return response()->json($data);
    }

    public function getTotalMember($outlet_id, $membership_type_id)
    {
        // Query Data
        $data = Membership::where('outlet_id', $outlet_id)->where('membership_type_id', $membership_type_id)->count();
        // response
        return response()->json([
            'total_member' => $data,
        ]);
    }

    // store
    public function store(MembershipTypeRequest $req)
    {
        $item = new MembershipType();
        $item->outlet_id = $req->outlet_id;
        $item->name = $req->name;
        if ($req->has('is_percent') && $req->is_percent == 1) {
            $membershipAmount = ($req->amount / 100);
            $item->max_amount = str_replace(['.', ','], ['', ''], $req->max_amount);
        } else {
            $membershipAmount = str_replace(['.', ','], ['', ''], $req->amount);
        }
        $item->is_percent = $req->has('is_percent') ? $req->is_percent : 0;
        $item->amount = $membershipAmount;
        $item->description = $req->has('description') ? $req->description : '';
        $item->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $item->id,
            'name' => $item->name
        ]);
    }

    // update
    public function update(MembershipTypeRequest $req, $id)
    {
        $item = MembershipType::find($id);
        if (!$item)
            return response()->make('', 204);
        $item->outlet_id = $req->outlet_id;
        $item->name = $req->name;
        if ($req->has('is_percent') && $req->is_percent == 1) {
            $couponAmount = ($req->amount / 100);
            $item->max_amount = str_replace(['.', ','], ['', ''], $req->max_amount);
        } else {
            $couponAmount = str_replace(['.', ','], ['', ''], $req->amount);
        }
        $item->is_percent = $req->has('is_percent') ? $req->is_percent : 0;
        $item->amount = $couponAmount;
        $item->description = $req->has('description') ? $req->description : '';
        $item->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $item->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $item = MembershipType::find($id);
        if (!$item)
            return response()->make('', 204);
        Membership::where('membership_type_id', $id)->delete();
        $item->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }
}
