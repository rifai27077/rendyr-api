<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\CompanyReferal;
use App\Models\Message;
use App\Models\Outlet;
use App\Models\User;
use App\Rules\CompanyReferalCode;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class CompanyReferalHistoryController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'claim_amount' => 'required'
        ], [
            'required' => 'Harap isi nominal saldo',
            'numeric' => 'Nominal harus berupa angka'
        ]);
    }

    // Index Page
    public function index(Request $req)
    {
        try {

            // Query Data
            $data = CompanyReferal::where('id', '!=', 1);

            if ($req->has('company_id') && $req->company_id != '') {
                $data->where('company_id', $req->company_id);
            }

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                // $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
                $data = $data->whereBetween('created_at', [Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'), Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s')]);
            }

            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $now = date('Y-m-d');
                    $datediff = strtotime($data->created_at) - strtotime($now);
                    $finalDateDiff = round($datediff / (60 * 60 * 24));
                    $url = 'manage-outlet';
                    return view('component.manage_outlet_action_column', compact('data', 'url', 'finalDateDiff'))->render();
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->addColumn('company_name', function ($data) {
                    return $data->company->name ?? '';
                })
                ->editColumn('outlet_member_name', function ($data) {
                    return $data->outletMembers->name ?? '';
                })
                ->editColumn('used_date', function ($data) {
                    return date('d-m-Y', strtotime($data->used_date));
                })
                ->editColumn('total_fee', function ($data) {
                    return number_format($data->total_fee ?? 0, 0, '.', '.');
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get 1 Data
    public function get($id, Request $req)
    {
        try {
            // Query Data
            $data = CompanyReferal::whereId($id)->first();
            if ($data) {
                $data['company_name'] = $data->company->name ?? '';
                $data['outlet_member_name'] = $data->outletMembers->name ?? '';
            }
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Claim Profit Share
    public function claimProfit(Request $req, $company_id)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $claimAmount = str_replace(['.', ','], ['', ''], $req->claim_amount);
            $saldoBefore = CompanyReferal::where('company_id', $company_id)->orderBy('id', 'DESC')->first()->total_fee ?? 0;
            // $referalCode = CompanyReferalCode

            if ($claimAmount > $saldoBefore) {
                return response()->json([
                    'claim_amount' => 'Nominal klaim tidak boleh melebihi jumlah total fee'
                ], 422);
            }

            $companyReferal = new CompanyReferal();
            $companyReferal->company_id = $company_id;
            $companyReferal->outlet_member_id = 0;
            $companyReferal->used_date = Carbon::now()->format('Y-m-d H:i:s');
            $companyReferal->fee = $claimAmount;
            $companyReferal->total_fee = $saldoBefore - $claimAmount;
            $companyReferal->is_out = 0;
            $companyReferal->save();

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
