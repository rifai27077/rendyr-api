<?php

namespace App\Http\Controllers;

use App\Helpers\OrderDetailHelper;
use App\Models\EmployeeCommission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class EmployeeCommissionController extends Controller
{
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'claim_amount' => 'required|numeric'
        ], [
            'required' => 'Harap isi nominal saldo',
            'numeric' => 'Nominal harus berupa angka'
        ]);
    }

    public function index(Request $req)
    {
        $data = EmployeeCommission::where([
            ['outlet_id', $req->outlet_id],
            ['order_workstate_id', 2]
        ])->orderBy('created_at', 'DESC')->get();
        return DataTables::of($data)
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
            ->addColumn('unformated_saldo', function ($data) {
                return $data->saldo;
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->addColumn('user_name', function ($data) {
                return $data->user->name ?? '';
            })
            ->make(true);
    }

    public function show(Request $req)
    {
        $data = User::where([
            ['outlet_id', $req->outlet_id],
            ['is_owner', '!=', 1],
            ['id', '!=', 2]
        ])->orderBy('created_at', 'DESC')->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('fee_amount', function ($data) {
                return 'Rp ' . number_format($data->employeeCommission->first()->fee_amount ?? 0, 0, '.', '.');
            })
            ->addColumn('claim_amount', function ($data) {
                return 'Rp ' . number_format($data->employeeCommission->first()->claim_amount ?? 0, 0, '.', '.');
            })
            ->addColumn('unformated_saldo', function ($data) {
                return $data->employeeCommission->first()->saldo ?? 0;
            })
            ->addColumn('saldo', function ($data) {
                return 'Rp ' . number_format($data->employeeCommission->first()->saldo ?? 0, 0, '.', '.');
            })
            ->make(true);
    }

    public function getByEmployee(Request $req, $userId)
    {
        $data = EmployeeCommission::selectRaw(
            '
                employee_commissions.*,
                order_details.product_id,
                order_details.employees_id,
                order_details.quantity,
                order_details.total_amount,
                order_details.promo_amount,
                order_details.final_amount_after_quote,
                order_details.tax_amount,                
                COALESCE(order_details.product_name, "") AS product_name,
                COALESCE(order_details.quantity, "") AS product_qty
            '
        )->leftJoin('order_details', function ($join) {
            $join->on('order_details.id', '=', 'employee_commissions.order_detail_id');
        })->where([
            ['employee_commissions.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['employee_commissions.user_id', $userId]
        ]);
        if ($req->has('startDate') && $req->startDate != "" && $req->has('endDate') && $req->endDate != "")
            $data = $data->whereBetween('employee_commissions.created_at', [
                Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'),
                Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s')
            ]);
        $data = $data->orderBy('employee_commissions.id', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('claim_amount', function ($data) {
                return 'Rp ' . number_format($data->claim_amount, 0, '.', '.');
            })
            ->editColumn('saldo', function ($data) {
                return 'Rp ' . number_format($data->saldo, 0, '.', '.');
            })
            ->addColumn('employees_id', function ($data) {
                $orderDetail = $data->orderDetail;
                $result = "";
                if ($orderDetail)
                    $result = json_decode($orderDetail->employees_id, true);
                return $result;
            })
            ->addColumn('product_amount', function ($data) {
                $amount = 0;
                $orderDetail = $data->orderDetail;
                if ($orderDetail)
                    $amount = OrderDetailHelper::getProductAmount($orderDetail) * $orderDetail->quantity;
                return $amount;
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    public function getLastCommission(Request $req, $userId)
    {
        $data = EmployeeCommission::where([
            ['outlet_id', $req->outlet_id],
            ['user_id', $userId],
            ['order_workstate_id', 2]
        ])->orderBy('created_at', 'DESC')->first();
        return response()->json($data);
    }

    public function claimCommission(Request $req, $userId)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $claimAmount = str_replace(['.', ','], ['', ''], $req->claim_amount);
        // $saldoBefore = EmployeeCommission::where('outlet_id', $req->outlet_id)->orderBy('id', 'DESC')->first()->saldo ?? 0;
        $saldoBefore = EmployeeCommission::where([
            ['user_id', $userId],
            ['outlet_id', $req->outlet_id],
            ['order_workstate_id', 2]
        ])->orderBy('created_at', 'DESC')->first()->saldo ?? 0;
        if ($claimAmount > $saldoBefore) {
            return response()->json([
                'claim_amount' => 'Nominal tidak boleh klaim melebihi jumlah saldo'
            ], 422);
        }
        $commissionHistory = new EmployeeCommission();
        $commissionHistory->outlet_id = $req->outlet_id;
        $commissionHistory->user_id = $userId;
        $commissionHistory->claim_amount = $claimAmount;
        $commissionHistory->fee_amount = 0;
        $commissionHistory->saldo = $saldoBefore - $commissionHistory->claim_amount;
        $commissionHistory->order_workstate_id = 2;
        $commissionHistory->save();
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Melakukan Klaim!',
        ]);
    }
}
