<?php

namespace App\Http\Controllers;

use App\Models\MarketingFeeHistory;
use App\Models\ReferalCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class MarketingFeeHistoryController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'claim_amount' => 'required|numeric'
        ], [
            'required' => 'Harap isi nominal saldo',
            'numeric' => 'Nominal harus berupa angka'
        ]);
    }

    // DataTable
    public function index(Request $req, $marketing_partner_id)
    {
        try {
            $data = MarketingFeeHistory::where([
                ['outlet_id', $req->outlet_id],
                ['marketing_partner_id', $marketing_partner_id]
            ])->orderBy('created_at', 'DESC')->get();
            return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('fee_amount', function($data) {
                return 'Rp ' . number_format($data->fee_amount, 0, '.', '.');
            })
            ->editColumn('claim_amount', function($data) {
                return 'Rp ' . number_format($data->claim_amount, 0, '.', '.');
            })
            ->editColumn('saldo', function($data) {
                return 'Rp ' . number_format($data->saldo, 0, '.', '.');
            })
            ->editColumn('date', function($data) {
                return date('d-m-Y', strtotime($data->date));
            })
            ->removeColumn('id')
            ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Claim Profit Share
    public function claimProfit(Request $req, $marketing_partner_id)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $claimAmount = str_replace(['.', ','], ['', ''], $req->claim_amount);
            $saldoBefore = MarketingFeeHistory::where('outlet_id', $req->outlet_id)->orderBy('id', 'DESC')->first()->saldo ?? 0;
            $referalCode = ReferalCode::where('marketing_partner_id', $marketing_partner_id)->first();
            if ($claimAmount > $saldoBefore) {
                return response()->json([
                    'claim_amount' => 'Nominal tidak boleh klaim melebihi jumlah saldo'
                ], 422);
            }
            $feeHistory = new MarketingFeeHistory();
            $feeHistory->outlet_id = $req->outlet_id;
            $feeHistory->marketing_partner_id = $marketing_partner_id;
            $feeHistory->marketing_partner_name = $referalCode->marketing_partner_name ?? '';
            $feeHistory->date = date('Y-m-d');
            $feeHistory->claim_amount = $claimAmount;
            $feeHistory->fee_amount = 0;
            $feeHistory->saldo = $saldoBefore - $feeHistory->claim_amount;
            $feeHistory->notes = '';
            $feeHistory->save();

            $referalCode = $referalCode->first();
            $referalCode->marketing_fee_saldo = $feeHistory->saldo;
            $referalCode->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Melakukan Klaim!',
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
