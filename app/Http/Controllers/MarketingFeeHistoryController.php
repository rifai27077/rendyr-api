<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClaimFeeAmountRequest;
use App\Models\MarketingFeeHistory;
use App\Models\ReferalCode;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MarketingFeeHistoryController extends Controller
{

    // datatable
    public function index(Request $req, $marketing_partner_id)
    {
        $data = MarketingFeeHistory::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['marketing_partner_id', $marketing_partner_id]
        ])->orderBy('created_at', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('fee_amount', function ($data) {
                return 'Rp ' . number_format($data->fee_amount, 0, '.', '.');
            })
            ->editColumn('claim_amount', function ($data) {
                return 'Rp ' . number_format($data->claim_amount, 0, '.', '.');
            })
            ->editColumn('saldo', function ($data) {
                return 'Rp ' . number_format($data->saldo, 0, '.', '.');
            })
            ->editColumn('date', function ($data) {
                return date('d-m-Y', strtotime($data->date));
            })
            ->orderColumn('date', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('date', $order);
            })
            ->orderColumn('fee_amount', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('fee_amount', $order);
            })
            ->orderColumn('claim_amount', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('claim_amount', $order);
            })
            ->orderColumn('saldo', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('saldo', $order);
            })
            ->make(true);
    }

    // claim profit share
    public function claimProfit(ClaimFeeAmountRequest $req, $marketing_partner_id)
    {
        $claimAmount = str_replace(['.', ','], ['', ''], $req->claim_amount);
        $saldoBefore = MarketingFeeHistory::where('outlet_id', $req->outlet_id)->where('marketing_partner_id', $marketing_partner_id)
            ->orderBy('id', 'DESC')->first()->saldo ?? 0;
        $referalCode = ReferalCode::where('marketing_partner_id', $marketing_partner_id)->first();
        if ($claimAmount > $saldoBefore) {
            return response()->json([
                'title' => 'error',
                'message' => 'Nominal klaim tidak boleh melebihi jumlah saldo',
                'exception' => 'claim amount exceeds balance'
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
        $referalCode->marketing_fee_saldo = $feeHistory->saldo;
        $referalCode->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Melakukan Klaim!',
        ]);
    }

    // graphic per line
    public function lineGraphic(Request $req, $outletId, $marketing_partner_id)
    {
        $marketinFeeHistoriesStartDate = MarketingFeeHistory::where([
            ['marketing_partner_id', $marketing_partner_id],
            ['outlet_id', $outletId]
        ])->orderBy('date', 'ASC')->first();
        $marketinFeeHistoriesEndDate = MarketingFeeHistory::where([
            ['marketing_partner_id', $marketing_partner_id],
            ['outlet_id', $outletId]
        ])->orderBy('date', 'DESC')->first();
        $dateStart = Carbon::now()->startOfWeek()->startOfDay()->format('Y-m-d');
        $dateEnd = Carbon::now()->format('Y-m-d');
        if ($marketinFeeHistoriesStartDate) {
            $dateStart = Carbon::parse($marketinFeeHistoriesStartDate->date)->format('Y-m-d');
        }
        if ($marketinFeeHistoriesEndDate) {
            $dateEnd = Carbon::parse($marketinFeeHistoriesEndDate->date)->format('Y-m-d');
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
        $marketinFeeHistories = $marketinFeeHistories->selectRaw('count(*) as total, marketing_partner_id, date_format(date, "%Y-%m-%d") as transaction_date')
            ->groupBy('transaction_date')->get();
        // response
        $data = ['value' => [], 'data' => $marketinFeeHistories->pluck('total', 'transaction_date'), 'categories' => $categories, 'periodes' => $periodes];
        return response()->json($data);
    }

}
