<?php

namespace App\Http\Controllers;

use App\Helpers\MarketingFeeHistoryHelper;
use App\Http\Requests\ReferalCodeRequest;
use App\Models\MarketingPartner;
use App\Models\ReferalCode;
use App\Rules\MarketingReferalCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ReferalCodeController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = ReferalCode::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('customer_discount', function ($data) {
                return round($data->customer_discount) . '%';
            })
            ->editColumn('marketing_cashback', function ($data) {
                if ($data->marketing_cashback_type == 1) {
                    return round($data->marketing_cashback) . '%';
                } else {
                    return 'Rp ' . number_format($data->marketing_cashback, 0, '.', '.');
                }
            })
            ->editColumn('marketing_fee_saldo', function ($data) {
                $balance = MarketingFeeHistoryHelper::getMarketingPartnerBalance($data->marketing_partner_id);
                return 'Rp ' . number_format($balance, 0, '.', '.');
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = ReferalCode::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->get();
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = ReferalCode::with('marketingPartner:id,name', 'marketingPartner.latestFee:marketing_partner_id,saldo')->find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // store
    public function store(ReferalCodeRequest $req)
    {
        $marketingPartner = MarketingPartner::find($req->marketing_partner_id);
        if (!$marketingPartner)
            return response()->make('', 204);
        $data = new ReferalCode();
        $data->outlet_id = $req->outlet_id;
        $data->marketing_partner_id = $marketingPartner->id;
        $data->marketing_partner_name = $marketingPartner->name;
        $data->referal_code = $req->referal_code;
        $data->customer_discount = $req->customer_discount;
        $data->marketing_cashback = str_replace(['.', ','], ['', ''], $req->marketing_cashback);
        $data->marketing_fee_saldo = 0;
        $data->marketing_cashback_type = $req->marketing_cashback_type;
        $data->description = $req->description;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $data->id
        ]);
    }

    // update
    public function update(ReferalCodeRequest $req, $id)
    {
        $marketingPartner = MarketingPartner::find($req->marketing_partner_id);
        if (!$marketingPartner)
            return response()->make('', 204);
        $data = ReferalCode::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->outlet_id = $req->outlet_id;
        $data->marketing_partner_id = $marketingPartner->id;
        $data->marketing_partner_name = $marketingPartner->name;
        $data->referal_code = $req->referal_code;
        $data->customer_discount = $req->customer_discount;
        $data->marketing_cashback = str_replace(['.', ','], ['', ''], $req->marketing_cashback);
        $data->marketing_fee_saldo = 0;
        $data->marketing_cashback_type = $req->marketing_cashback_type;
        $data->description = $req->description;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $data->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $data = ReferalCode::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->delete();
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

}
