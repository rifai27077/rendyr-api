<?php

namespace App\Http\Controllers;

use App\Models\MarketingPartner;
use App\Models\ReferalCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ReferalCodeController extends Controller
{

    private $rules;

    public function __construct(Request $req)
    {
        $this->rules = [
            'outlet_id' => 'required|exists:outlets,id',
            'marketing_partner_id' => 'required|exists:marketing_partners,id',
            'referal_code' => 'required|numeric|unique:marketing_partners,referal_code',
            'customer_discount' => 'required|numeric',
            'marketing_cashback' => 'required|numeric',
            'marketing_fee_saldo' => 'required|numeric',
            'marketing_cashback_type' => 'required'
        ];
    }

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), $this->rules);
    }

    // DataTable
    public function index(Request $req)
    {
        try {
            $data = ReferalCode::where('outlet_id', $req->outlet_id);
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) use ($req) {
                $url = 'marketing-partner';
                $outlet_id = $req->outlet_id;
                return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);
        } catch (\Exception $e) {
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
            $data->marketing_cashback = $req->marketing_cashback;
            $data->marketing_fee_saldo = $req->marketing_fee_saldo;
            $data->marketing_cashback_type = $req->marketing_cashback_type;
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
        $this->rules['referal_code'] = 'email:rfc,dns|unique:marketing_partners,referal_code,' . $id;
        $validator = $this->validation($req);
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
            $data->marketing_cashback = $req->marketing_cashback;
            $data->marketing_fee_saldo = $req->marketing_fee_saldo;
            $data->marketing_cashback_type = $req->marketing_cashback_type;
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
