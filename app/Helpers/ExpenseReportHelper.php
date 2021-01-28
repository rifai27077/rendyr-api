<?php

namespace App\Helpers;

use App\Models\Expense;
use App\Models\Payroll;
use App\Models\CashFlow;
use App\Models\Po;
use Illuminate\Support\Carbon;

class ExpenseReportHelper
{

    public static function getExpenseReport($table, $dateType, $dateStart, $dateEnd, $outlet_id)
    {
        $data = $table;
        if ($dateType == 'days') { // Sum last 7 days
            $dateStart = Carbon::now();
            $dateEnd = $dateStart->subDays(7);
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
            ->removeColumn('id')
            ->make(true);
    }

    public static function getMaxOrMinCategory($dateType, $dateStart, $dateEnd, $outlet_id)
    {
        $arr = [];
        $response = [];
        // Sum Expense
        $expense = new Expense;
        // Sum CashFlow
        $cashFlow = new Cashflow;
        $cashFlow->where([
            ['is_debit', 0]
        ]);
        // Sum Purchase Order
        $purchase = new Po;
        // Sum Payroll
        $payroll = new Payroll;

        if ($dateType == 'days') { // Sum last 7 days
            $dateStart = Carbon::now()->startOfDay();
            $dateEnd = $dateStart->subDays(7);
            $expense->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $cashFlow->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $payroll->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $purchase->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        } else if ($dateType == 'thisMonth') { // Sum this month
            $month = Carbon::now()->format('m')->startOfMonth()->startOfDay();
            $expense->whereMonth('created_at', $month)->where('outlet_id', $outlet_id);
            $cashFlow->whereMonth('created_at', $month)->where('outlet_id', $outlet_id);
            $payroll->whereMonth('created_at', $month)->where('outlet_id', $outlet_id);
            $purchase->whereMonth('created_at', $month)->where('outlet_id', $outlet_id);
        } else if ($dateType == 'lastMonth') { // Sum last month
            $lastMonth = Carbon::now()->subMonth()->format('m')->startOfMonth()->startOfDay();
            $expense->whereMonth('created_at', $lastMonth)->where('outlet_id', $outlet_id);
            $payroll->whereMonth('created_at', $lastMonth)->where('outlet_id', $outlet_id);
            $cashFlow->whereMonth('created_at', $lastMonth)->where('outlet_id', $outlet_id);
            $purchase->whereMonth('created_at', $lastMonth)->where('outlet_id', $outlet_id);
        } else if ($dateType == 'year') { // Sum this year
            $year = Carbon::now()->format('Y')->startOfYear()->startOfDay();
            $expense->whereYear('created_at', $year)->where('outlet_id', $outlet_id);
            $payroll->whereYear('created_at', $year)->where('outlet_id', $outlet_id);
            $purchase->whereYear('created_at', $year)->where('outlet_id', $outlet_id);
            $cashFlow->whereYear('created_at', $year)->where('outlet_id', $outlet_id);
        } else if ($dateType == 'lastYears') { // Sum last year
            $lastYear = Carbon::now()->subYear()->format('Y')->startOfYear()->startOfDay();
            $expense->whereYear('created_at', $lastYear)->where('outlet_id', $outlet_id);
            $payroll->whereYear('created_at', $lastYear)->where('outlet_id', $outlet_id);
            $cashFlow->whereYear('created_at', $lastYear)->where('outlet_id', $outlet_id);
            $purchase->whereYear('created_at', $lastYear)->where('outlet_id', $outlet_id);
        } else if ($dateType == 'custom') { // Sum custom date
            $expense->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $payroll->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $purchase->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $cashFlow->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        }

        $arr = [
            'Kategori Lainnya' => intval($expense->sum('amount')),
            'Kategori Umum' => intval($cashFlow->sum('amount')),
            'Kategori Stock Material' => intval($purchase->sum('total_amount')),
            'Kategori Penggajian' => intval($payroll->sum('amount')),
        ];
        
        $response['max'] = [
            'key' => array_keys($arr, max($arr))[0],
            'value' => max($arr)
        ];
        $response['min'] = [
            'key' => array_keys($arr, min($arr))[0],
            'value' => min($arr)
        ];

        return $response;
    }

    public static function getSummary($table, $dateType, $dateStart, $dateEnd)
    {
        $data = $table;
        if ($dateType == 'days') { // Sum last 7 days
            $dateEnd = Carbon::now();
            $dateStart = Carbon::now()->subDays(7);
            $data = $data->whereBetween('created_at', [$dateStart, $dateEnd]);
        } else if ($dateType == 'thisMonth') { // Sum this month
            $month = Carbon::now()->format('m');
            $data = $data->whereMonth('created_at', $month);
        } else if ($dateType == 'lastMonth') { // Sum last month
            $lastMonth = Carbon::now()->subMonth()->format('m');
            $data = $data->whereMonth('created_at', $lastMonth);
        } else if ($dateType == 'year') { // Sum this year
            $year = Carbon::now()->format('Y');
            $data = $data->whereYear('created_at', $year);
        } else if ($dateType == 'lastYears') { // Sum last year
            $lastYear = Carbon::now()->subYear()->format('Y');
            $data = $data->whereYear('created_at', $lastYear);
        } else if ($dateType == 'custom') { // Sum custom date
            $data = $data->whereBetween('created_at', [$dateStart, $dateEnd]);
        }

        return $data->where('is_debit', 0);
    }

}
