<?php

namespace App\Helpers;

use App\Models\Expense;
use App\Models\Payroll;
use App\Models\CashFlow;
use App\Models\Po;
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
        // Sum Purchase Order
        $purchase = new Po;
        // Sum Payroll
        $payroll = new Payroll;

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

        $expense = $expense->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        $payroll = $payroll->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        $purchase = $purchase->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
        $cashFlow = $cashFlow->whereBetween('created_at', [$dateStart, $dateEnd])->where([
            ['outlet_id', $outlet_id],
            ['is_debit', 0]
        ]);

        $arr = [
            'Lainnya' => intval($expense->sum('amount')),
            'Umum' => intval($cashFlow->sum('amount')),
            'Bahan Baku' => intval($purchase->sum('total_amount')),
            'Penggajian' => intval($payroll->sum('amount')),
        ];

        $response['max'] = [
            'key' => array_keys($arr, max($arr))[0],
            'value' => max($arr)
        ];
        $response['min'] = [
            'key' => array_keys($arr, min(array_filter($arr)))[0],
            'value' => min(array_filter($arr))
        ];

        return $response;
    }

    public static function getSummary($table, $dateType, $dateStart, $dateEnd, $outlet_id)
    {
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
