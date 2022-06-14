<?php

namespace App\Http\Controllers;

use App\Models\MarketingFeeHistory;
use App\Models\ReferalCode;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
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
            $saldoBefore = MarketingFeeHistory::where('outlet_id', $req->outlet_id)->where('marketing_partner_id', $marketing_partner_id)
            ->orderBy('id', 'DESC')->first()->saldo ?? 0;
            $referalCode = ReferalCode::where('marketing_partner_id', $marketing_partner_id)->first();
            if ($claimAmount > $saldoBefore) {
                return response()->json([
                    'claim_amount' => 'Nominal klaim tidak boleh melebihi jumlah saldo'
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

            // $referalCode = $referalCode->first();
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

    // graphic per line
    public function lineGraphic(Request $req, $outletId, $marketing_partner_id)
    {
        try {

            // Query Data

            $marketinFeeHistoriesStartDate = MarketingFeeHistory::where([
                ['marketing_partner_id', $marketing_partner_id],
                ['outlet_id', $outletId]
            ])->first();
            $marketinFeeHistoriesEndDate = MarketingFeeHistory::where([
                ['marketing_partner_id', $marketing_partner_id],
                ['outlet_id', $outletId]
            ])->latest('created_at')->first();

            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d');
            $dateEnd = Carbon::now()->format('Y-m-d');
            if($marketinFeeHistoriesStartDate){
                $dateStart = Carbon::parse($marketinFeeHistoriesStartDate->created_at)->format('Y-m-d');
            }
            if($marketinFeeHistoriesEndDate){
                $dateEnd = Carbon::parse($marketinFeeHistoriesEndDate->created_at)->format('Y-m-d');
            }

            $categories = CarbonPeriod::create($dateStart, $dateEnd);
            $categories = $categories->toArray();
            $periodes = $categories;

            for ($a = 0; $a < count($periodes); $a++) {
                $periodes[$a] = $periodes[$a]->format('Y-m-d');
            }
            $marketinFeeHistories = MarketingFeeHistory::where([
                ['marketing_partner_id', $marketing_partner_id],
                ['outlet_id', $outletId]
            ]);

            $marketinFeeHistories = $marketinFeeHistories->selectRaw('count(*) as total, marketing_partner_id, date_format(created_at, "%Y-%m-%d") as transaction_date')
                                    ->groupBy('transaction_date')->get();


            $data = ['value' => [], 'data' => $marketinFeeHistories->pluck('total', 'transaction_date'), 'categories' => $categories, 'periodes' => $periodes];

            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
