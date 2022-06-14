<?php

namespace App\Http\Controllers;

use App\Helpers\MarketingFeeHistoryHelper;
use App\Models\MarketingFeeHistory;
use App\Models\MarketingPartner;
use App\Models\ReferalCode;
use App\Rules\MarketingReferalCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ReferalCodeController extends Controller
{

    // Validation
    private function validation($req, $id = null)
    {
        $rules = [
            'outlet_id' => 'required|exists:outlets,id',
            'marketing_partner_id' => 'required|exists:marketing_partners,id',
            'referal_code' => ['required', new MarketingReferalCode($req->outlet_id)],
            'customer_discount' => 'required|numeric',
            'marketing_cashback' => 'required|numeric',
            'marketing_cashback_type' => 'required'
        ];
        if ($req->marketing_cashback_type == 1) {
            $rules['marketing_cashback'] = 'required|digits_between:1,2';
        }
        if ($id) {
            $rules['referal_code'] = 'required|unique:marketing_referal_codes,referal_code,' . $id . ',id,outlet_id,' . $req->outlet_id .  ',deleted_at,NULL';
        }
        return Validator::make($req->all(), $rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'unique'  => ':attribute sudah terpakai',
            'numeric' => 'Kolom :attribute harus berupa angka',
        ], [
            'marketing_partner_id' => 'partner marketing',
            'referal_code' => 'kode referal',
            'customer_discount' => 'diskon pelanggan',
            'marketing_cashback' => 'profit share',
        ]);
    }

    // DataTable
    public function index(Request $req)
    {
        try {
            $data = ReferalCode::where('outlet_id', $req->outlet_id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'referal-code';
                    $outlet_id = $req->outlet_id;
                    return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
                })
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
                    $balance = MarketingFeeHistoryHelper::getMarketingPartnerSaldo($data->marketing_partner_id);
                    // dd($balance);
                    return 'Rp ' . number_format($balance, 0, '.', '.');
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All
    public function fetch(Request $req)
    {
        try {
            $data = ReferalCode::where('outlet_id', $req->outlet_id)->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get
    public function get($id)
    {
        try {
            $data = ReferalCode::whereId($id)->first();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $marketingPartner = MarketingPartner::whereId($req->marketing_partner_id)->first();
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

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update
    public function update(Request $req, $id)
    {
        $validator = $this->validation($req, $id);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $marketingPartner = MarketingPartner::whereId($req->marketing_partner_id)->first();
            $data = ReferalCode::whereId($id)->first();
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

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Delete
    public function delete($id)
    {
        try {
            // Delete Data
            ReferalCode::whereId($id)->delete();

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
