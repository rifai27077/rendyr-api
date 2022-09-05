<?php

namespace App\Helpers;

use App\Models\Expense;
use App\Models\Payroll;
use App\Models\CashFlow;
use App\Models\Po;
use App\Models\ProductMaterial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Yajra\DataTables\Facades\DataTables;

class ExpenseReportHelper
{

    public static function getExpenseReport($table, $dateType, $dateStart, $dateEnd, $outlet_id)
    {
        $data = $table;
        if ($dateType == 'days') { // Sum last 7 days
            $dateStart = Carbon::now();
            $dateEnd = $dateStart->subDays(7);
            $data->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        } else if ($dateType == 'thisDay') { // Sum this day
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            $data->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        } else if ($dateType == 'thisMonth') { // Sum this month
            $month = Carbon::now()->format('m');
            $data->whereMonth('created_at', $month)->where('outlet_id', $outlet_id);
        } else if ($dateType == 'lastMonth') { // Sum last month
            $lastMonth = Carbon::now()->subMonth()->format('m');
            $data->whereMonth('created_at', $lastMonth)->where('outlet_id', $outlet_id);
        } else if ($dateType == 'year') { // Sum this year
            $year = Carbon::now()->format('Y');
            $data->whereYear('created_at', $year)->where('outlet_id', $outlet_id);
        } else if ($dateType == 'lastYears') { // Sum last year
            $lastYear = Carbon::now()->subYear()->format('Y');
            $data->whereYear('created_at', $lastYear)->where('outlet_id', $outlet_id);
        } else if ($dateType == 'custom') { // Sum custom date
            $data->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        }

        $data = ExpenseReportHelper::getExpenseDataTable($data);
        return $data;
    }

    public static function getExpenseDataTable($data)
    {
        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->addColumn('description', function ($data) {
                return $data->description;
            })
            ->addColumn('category', function ($data) {
                return $data->expenseCategory->name;
            })
            ->addColumn('total_amount', function ($data) {
                $dataAmount = "Rp " . $data->amount;
                return $dataAmount;
            })

            ->make(true);
    }

    public static function getMaxOrMinCategory($dateType, $dateStart, $dateEnd, $outlet_id)
    {
        $arr = [];
        $response = [];

        // Sum Expense
        $expense = new Expense;
        // Sum CashFlow
        // $cashFlow = new Cashflow;
        // Sum Purchase Order
        $purchase = new Po;
        // Sum Payroll
        // $payroll = new Payroll;

        if ($dateType == 'days') { // Sum last 7 days
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
        } else if ($dateType == 'thisDay') { // Sum this day
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($dateType == 'thisMonth') { // Sum this month
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
        } else if ($dateType == 'lastMonth') { // Sum last month
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($dateType == 'year') { // Sum this year
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($dateType == 'custom') { // Sum custom date
            $dateStart = Carbon::parse($dateStart)
                ->startOfDay()
                ->toDateTimeString();
            $dateEnd = Carbon::parse($dateEnd)
                ->endOfDay()
                ->toDateTimeString();
        }

        $expenseMax = $expense->selectRaw('id, max(amount) as amount')->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id)->has('expenseCategory')
        ->get();
        $expenseMin = $expense->selectRaw('id, min(amount) as amount')->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id)->has('expenseCategory')
        ->get();
        // $payroll = $payroll->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        $purchaseMax = $purchase->join('product_materials','product_materials.id','=','po.product_material_id')->selectRaw('po.id,product_materials.id as material, max(total_amount) as amount')->whereBetween('po.created_at', [$dateStart, $dateEnd])->where('po.outlet_id', $outlet_id)->get();
        $purchaseMin = $purchase->join('product_materials','product_materials.id','=','po.product_material_id')->selectRaw('po.id,product_materials.id as material, min(total_amount) as amount')->whereBetween('po.created_at', [$dateStart, $dateEnd])->where('po.outlet_id', $outlet_id)->get();
        // $cashFlow = $cashFlow->whereBetween('created_at', [$dateStart, $dateEnd])->where([
        //     ['outlet_id', $outlet_id],
        //     ['is_debit', 0]
        // ]);
        // dd($expense,$purchase);
        

        // $arr = [
        //     'Pengeluaran' => intval($expense->sum('amount')),
        //     // 'Umum' => intval($cashFlow->sum('amount')),
        //     'Bahan Baku' => intval($purchase->sum('total_amount')),
        //     'Penggajian' => intval($payroll->sum('amount')),
        // ];
        
        

        if($expenseMax[0]['amount'] >= $purchaseMax[0]['amount']){
            $max = $expenseMax[0];
            $datas = Expense::where('amount',$max['amount'])->first();
            $max['name'] = $datas->explanation ?? "-";
            // dd($datas);
        }else{
            $max = $purchaseMax[0];
            if($max->has('material')){
                $po = Po::where('total_amount',$max['total_amount'])->first();
                $datas = ProductMaterial::find($po->product_material_id);
                $max['name'] = $datas->name ?? "-";
            }else{
                $max['name'] = "-";
            }
        }

        if($expenseMin[0]['amount'] <= $purchaseMin[0]['amount']){
            $min = $expenseMin[0];
            $datas = Expense::where('amount',$min['amount'])->first();
            $min['name'] = $datas->explanation ?? "-";
        }else{
            $min = $purchaseMin;
            if($min->has('material')){
                $po = Po::where('total_amount',$min['total_amount'])->first();
                $datas = ProductMaterial::find($po->product_material_id);
                $min['name'] = $datas->name ?? "-";
            }else{
                $min['name'] = "-";
            }
        }

        // dd($expenseMax,$expenseMin,$purchaseMax,$purchaseMin);

        // dd($max,$min);

        

        

        $response['min'] = [
            'key' => $min['name'],
            'value' =>  $min['amount'] ?? 0
        ];

        $response['max'] = [
            'key' => $max['name'],
            'value' =>  $max['amount'] ?? 0
        ];

        return $response;
    }

    public static function getSummary($table, $dateType, $dateStart, $dateEnd, $outlet_id)
    {
        // dd("ini");
        $data = $table;
        if ($dateType == 'days') { // Sum last 7 days
            $dateStart = Carbon::now()->subDays(7);
            $dateEnd = Carbon::now();
            $data = $data->whereBetween('created_at', [$dateStart, $dateEnd]);
        } else if ($dateType == 'thisDay') { // Sum this day
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($dateType == 'thisMonth') { // Sum this month
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
        } else if ($dateType == 'lastMonth') { // Sum last month
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($dateType == 'year') { // Sum this year
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($dateType == 'custom') { // Sum custom date
            $dateStart = Carbon::parse($dateStart)
                ->startOfDay()
                ->toDateTimeString();
            $dateEnd = Carbon::parse($dateEnd)
                ->endOfDay()
                ->toDateTimeString();
        }

        $data = $data->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        return $data;
    }
}
