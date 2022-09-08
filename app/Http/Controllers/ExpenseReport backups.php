<?php

namespace App\Http\Controllers;

use App\Helpers\ExpenseReportHelper;
use App\Models\CashFlow;
use App\Models\Po;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Yajra\DataTables\DataTables;

class ExpenseReportBackups extends Controller
{

    // get expense category
    public function category()
    {
        $data = ExpenseCategory::all();

        return response()->json($data);
    }
    // Purcase Report

    // ====================== Function library =================
    public function expenseGeneral($id, $dateStart, $dateEnd, $type)
    {

        $data = CashFlow::with('expenseCategory')->where([
            ['outlet_id', $id],
            ['is_debit', 0]
        ])->whereBetween('created_at', [$dateStart, $dateEnd])->get();

        // Return Response JSON
        return $data;
    }

    public function productMaterialExpense($id, $dateStart, $dateEnd, $type)
    {


        $data = Po::with('productMaterial', 'expenseCategory')->where('outlet_id', $id)
            ->whereBetween('po_date', [$dateStart, $dateEnd])->get();

        return $data;
    }

    public function payrollExpense($id, $dateStart, $dateEnd)
    {
        $data = Payroll::with('user', 'expenseCategory')
            ->where('outlet_id', $id)->whereBetween('created_at', [$dateStart, $dateEnd])->get();

        return $data;
    }

    public function otherExpense($id, $dateStart, $dateEnd, $expenseCategoryId)
    {

        $data = Expense::with('expenseCategory')
            ->where('expense_category_id', $expenseCategoryId)
            ->where('outlet_id', $id)
            ->whereBetween('created_at', [$dateStart, $dateEnd])->get();

        return $data;
    }

    public function showSummary($id, $dateStart, $dateEnd)
    {
        // $general = CashFlow::selectRaw('cash_flows.name as name,cash_flows.amount as total, expense_categories.name as category, cash_flows.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'cash_flows.expense_category_id')
        //     ->where([
        //         ['cash_flows.outlet_id', $id],
        //         ['cash_flows.is_debit', 0]
        //     ])->whereBetween('cash_flows.created_at', [$dateStart, $dateEnd]);

        // $material = Po::selectRaw('expense_categories.name as name,po.total_amount as total, expense_categories.name as category, product_materials.name as deskripsi ')
        //     ->join('expense_categories', 'expense_categories.id', '=', 'po.expense_category_id')
        //     ->join('product_materials', 'product_materials.id', '=', 'po.product_material_id')
        //     ->where('po.outlet_id', $id)
        //     ->whereBetween('po_date', [$dateStart, $dateEnd]);

        // $payroll = Payroll::selectRaw('expense_categories.name as name,payrolls.amount as total,expense_categories.name as category ,users.name as deskripsi')
        //     ->join('expense_categories', 'expense_categories.id', '=', 'payrolls.expense_category_id')
        //     ->join('users', 'users.id', '=', 'payrolls.user_id')
        //     ->where('payrolls.outlet_id', $id)
        //     ->whereBetween('payrolls.created_at', [$dateStart, $dateEnd]);

        // $internet = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi ')
        //     ->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', $id)
        //     ->where('expenses.expense_category_id', 4)
        //     ->whereBetween('expenses.expense_date', [$dateStart, $dateEnd]);

        // $stationary = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', $id)
        //     ->where('expenses.expense_category_id', 5)
        //     ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        // $operational = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', $id)
        //     ->where('expenses.expense_category_id', 6)
        //     ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $electronic = Expense::selectRaw('expense_categories.name as name, sum(expenses.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $id)
            ->groupBy('expenses.expense_category_id')
            ->whereBetween('expenses.expense_date', [$dateStart, $dateEnd])
            // ->union($general)
            // ->union($material)
            // ->union($payroll)
            // ->union($internet)
            // ->union($stationary)
            // ->union($operational)
            ->get();

        return $electronic;
    }
    
    public function showAll($id, $dateStart, $dateEnd)
    {
        // $general = CashFlow::selectRaw('cash_flows.name as name,cash_flows.amount as total, expense_categories.name as category, cash_flows.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'cash_flows.expense_category_id')
        //     ->where([
        //         ['cash_flows.outlet_id', $id],
        //         ['cash_flows.is_debit', 0]
        //     ])->whereBetween('cash_flows.created_at', [$dateStart, $dateEnd]);

        $material = Po::selectRaw('expense_categories.name as name,po.total_amount as total, expense_categories.name as category, product_materials.name as deskripsi ')
            ->join('expense_categories', 'expense_categories.id', '=', 'po.expense_category_id')
            ->join('product_materials', 'product_materials.id', '=', 'po.product_material_id')
            ->where('po.outlet_id', $id)
            ->whereBetween('po_date', [$dateStart, $dateEnd]);

        $payroll = Payroll::selectRaw('expense_categories.name as name,payrolls.amount as total,expense_categories.name as category ,users.name as deskripsi')
            ->join('expense_categories', 'expense_categories.id', '=', 'payrolls.expense_category_id')
            ->join('users', 'users.id', '=', 'payrolls.user_id')
            ->where('payrolls.outlet_id', $id)
            ->whereBetween('payrolls.created_at', [$dateStart, $dateEnd]);

        // $internet = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi ')
        //     ->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', $id)
        //     ->where('expenses.expense_category_id', 4)
        //     ->whereBetween('expenses.expense_date', [$dateStart, $dateEnd]);

        // $stationary = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', $id)
        //     ->where('expenses.expense_category_id', 5)
        //     ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        // $operational = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', $id)
        //     ->where('expenses.expense_category_id', 6)
        //     ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $electronic = Expense::selectRaw('expense_categories.name as name, expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $id)
            // ->groupBy('expenses.expense_category_id')
            ->whereBetween('expenses.expense_date', [$dateStart, $dateEnd])
            // ->union($general)
            ->union($material)
            ->union($payroll)
            // ->union($internet)
            // ->union($stationary)
            // ->union($operational)
            ->get();

        return $electronic;
    }

    public function summaryAll(Request $req)
    {
        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == 'thisDay') { // Sum this Day
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "custom") {
            $dateStart = Carbon::parse($req->dateStart)
                ->startOfDay()
                ->toDateTimeString();

            $dateEnd = Carbon::parse($req->dateEnd)
                ->endOfDay()
                ->toDateTimeString();
        }

        $general = CashFlow::selectRaw('cash_flows.name as name,cash_flows.amount as total, expense_categories.name as category, cash_flows.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'cash_flows.expense_category_id')
            ->where([
                ['cash_flows.outlet_id', $req->id],
                ['cash_flows.is_debit', 0]
            ])->whereBetween('cash_flows.created_at', [$dateStart, $dateEnd]);

        $material = Po::selectRaw('expense_categories.name as name,po.total_amount as total, expense_categories.name as category, product_materials.name as deskripsi ')
            ->join('expense_categories', 'expense_categories.id', '=', 'po.expense_category_id')
            ->join('product_materials', 'product_materials.id', '=', 'po.product_material_id')
            ->where('po.outlet_id', $req->id)
            ->whereBetween('po_date', [$dateStart, $dateEnd]);

        $payroll = Payroll::selectRaw('expense_categories.name as name,payrolls.amount as total,expense_categories.name as category ,users.name as deskripsi')
            ->join('expense_categories', 'expense_categories.id', '=', 'payrolls.expense_category_id')
            ->join('users', 'users.id', '=', 'payrolls.user_id')
            ->where('payrolls.outlet_id', $req->id)
            ->whereBetween('payrolls.created_at', [$dateStart, $dateEnd]);

        $internet = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deksripsi ')
            ->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $req->id)
            ->where('expenses.expense_category_id', 4)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $stationary = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deksripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $req->id)
            ->where('expenses.expense_category_id', 5)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $operational = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deksripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $req->id)
            ->where('expenses.expense_category_id', 6)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $electronic = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deksripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $req->id)
            ->where('expenses.expense_category_id', 7)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd])
            ->union($general)
            ->union($material)
            ->union($payroll)
            ->union($internet)
            ->union($stationary)
            ->union($operational)
            ->get();

        $amount = 0;
        foreach($electronic as $data)
        {
            $amount = $amount + $data['total'];
        }

        return response()->json($amount);
    }

    // ====================== chart ========================
    public function expenseChart(Request $req)
    {
        $arr = [];


        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == 'thisDay') { // Sum this Day
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "custom") {
            $dateStart = $req->start;
            $dateEnd = $req->end;
        } else {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
        }
        $id = $req->id;

        // sum
        $general = CashFlow::selectRaw('expense_categories.name as name,sum(cash_flows.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'cash_flows.expense_category_id')
            ->where('cash_flows.outlet_id', $id)->whereBetween('cash_flows.created_at', [$dateStart, $dateEnd])->get();

        $material = Po::selectRaw('expense_categories.name as name,sum(po.total_amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'po.expense_category_id')->where('po.outlet_id', $id)
            ->whereBetween('po_date', [$dateStart, $dateEnd])->get();

        $payroll = Payroll::selectRaw('expense_categories.name as name,sum(payrolls.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'payrolls.expense_category_id')
            ->where('payrolls.outlet_id', $id)
            ->whereBetween('payrolls.created_at', [$dateStart, $dateEnd])->get();

        $internet = Expense::selectRaw('expense_categories.name as name,sum(expenses.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $id)
            ->where('expense_category_id', 4)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd])->get();

        $stationary = Expense::selectRaw('expense_categories.name as name,sum(expenses.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $id)
            ->where('expense_category_id', 5)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd])->get();

        $operational = Expense::selectRaw('expense_categories.name as name,sum(expenses.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $id)
            ->where('expense_category_id', 6)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd])->get();

        $electronic = Expense::selectRaw('expense_categories.name as name,sum(expenses.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $id)
            ->where('expense_category_id', 7)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd])->get();

        $arr = json_encode(
            array_merge(
                json_decode($general, true),
                json_decode($material, true),
                json_decode($payroll, true),
                json_decode($internet, true),
                json_decode($stationary, true),
                json_decode($operational, true),
                json_decode($electronic, true),
            )
        );


        return response($arr);
    }



    // ====================== expense Function check Condition  ===================

    public function expenseIndex(Request $req)
    {
        try {
            // function general Expense


            // Query Data
            // Where Day Custom
            if ($req->date_type == "custom") {

                $dateStart = Carbon::parse($req->dateStart)
                    ->startOfDay()
                    ->toDateTimeString();

                $dateEnd = Carbon::parse($req->dateEnd)
                    ->endOfDay()
                    ->toDateTimeString();

                $id = $req->id;
                $type = $req->date_type;
                $category = $req->category;

                

                if ($req->category == "1") {
                    return DataTables::of($this->expenseGeneral($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "2") {

                    return DataTables::of($this->productMaterialExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('po_date', function ($data) {
                            return date('d-m-Y', strtotime($data->po_date));
                        })
                        ->addColumn('product_material', function ($data) {
                            return $data->productMaterial->name;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->total_amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('payroll_date', function ($data) {
                            return date('d-m-Y', strtotime($data->payroll_date));
                        })
                        ->addColumn('user', function ($data) {
                            return $data->user->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('period', function ($data) {
                            return $data->period;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if (
                    $req->category == "4" ||
                    $req->category == "5" ||
                    $req->category == "6" ||
                    $req->category == "7"
                ) {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $category))
                        ->addIndexColumn()
                        ->editColumn('created_at', function ($data) {
                            return date('d-m-Y', strtotime($data->created_at));
                        })
                        ->addColumn('explanation', function ($data) {
                            return $data->explanation;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "semua") {

                    return DataTables::of($this->showAll($id, $dateStart, $dateEnd))
                        ->addIndexColumn()
                        ->addColumn('name', function ($data) {
                            return $data->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->deskripsi;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->category;
                        })
                        ->addColumn('total', function ($data) {
                            $dataAmount =  number_format($data->total);
                            return $dataAmount;
                        })
                        ->make(true);
                }
            }
            // Where this day
            else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
                $id = $req->id;
                $type = $req->date_type;
                $category = $req->category;

                if ($req->category == "1") {

                    return DataTables::of($this->expenseGeneral($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "2") {

                    return DataTables::of($this->productMaterialExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('po_date', function ($data) {
                            return date('d-m-Y', strtotime($data->po_date));
                        })
                        ->addColumn('product_material', function ($data) {
                            return $data->productMaterial->name;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->total_amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('payroll_date', function ($data) {
                            return date('d-m-Y', strtotime($data->payroll_date));
                        })
                        ->addColumn('user', function ($data) {
                            return $data->user->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('period', function ($data) {
                            return $data->period;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if (
                    $req->category == "4" ||
                    $req->category == "5" ||
                    $req->category == "6" ||
                    $req->category == "7"
                ) {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $category))
                        ->addIndexColumn()
                        ->editColumn('created_at', function ($data) {
                            return date('d-m-Y', strtotime($data->created_at));
                        })
                        ->addColumn('explanation', function ($data) {
                            return $data->explanation;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "semua") {

                    return DataTables::of($this->showAll($id, $dateStart, $dateEnd))
                        ->addIndexColumn()
                        ->addColumn('name', function ($data) {
                            return $data->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->deskripsi;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->category;
                        })
                        ->addColumn('total', function ($data) {
                            $dataAmount =  number_format($data->total);
                            return $dataAmount;
                        })
                        ->make(true);
                }
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
                $id = $req->id;
                $type = $req->date_type;
                $category = $req->category;

                if ($req->category == "1") {

                    return DataTables::of($this->expenseGeneral($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "2") {

                    return DataTables::of($this->productMaterialExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('po_date', function ($data) {
                            return date('d-m-Y', strtotime($data->po_date));
                        })
                        ->addColumn('product_material', function ($data) {
                            return $data->productMaterial->name;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->total_amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('payroll_date', function ($data) {
                            return date('d-m-Y', strtotime($data->payroll_date));
                        })
                        ->addColumn('user', function ($data) {
                            return $data->user->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('period', function ($data) {
                            return $data->period;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if (
                    $req->category == "4" ||
                    $req->category == "5" ||
                    $req->category == "6" ||
                    $req->category == "7"
                ) {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $category))
                        ->addIndexColumn()
                        ->editColumn('created_at', function ($data) {
                            return date('d-m-Y', strtotime($data->created_at));
                        })
                        ->addColumn('explanation', function ($data) {
                            return $data->explanation;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "semua") {

                    return DataTables::of($this->showAll($id, $dateStart, $dateEnd))
                        ->addIndexColumn()
                        ->addColumn('name', function ($data) {
                            return $data->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->deskripsi;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->category;
                        })
                        ->addColumn('total', function ($data) {
                            $dataAmount =  number_format($data->total);
                            return $dataAmount;
                        })
                        ->make(true);
                }
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                // where type == this month dateStart = month , dateEnd = year
                $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
                $id = $req->id;
                $type = $req->date_type;
                $category = $req->category;

                if ($req->category == "1") {
                    return DataTables::of($this->expenseGeneral($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "2") {

                    return DataTables::of($this->productMaterialExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('po_date', function ($data) {
                            return date('d-m-Y', strtotime($data->po_date));
                        })
                        ->addColumn('product_material', function ($data) {
                            return $data->productMaterial->name;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->total_amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('payroll_date', function ($data) {
                            return date('d-m-Y', strtotime($data->payroll_date));
                        })
                        ->addColumn('user', function ($data) {
                            return $data->user->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('period', function ($data) {
                            return $data->period;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if (
                    $req->category == "4" ||
                    $req->category == "5" ||
                    $req->category == "6" ||
                    $req->category == "7"
                ) {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $category))
                        ->addIndexColumn()
                        ->editColumn('created_at', function ($data) {
                            return date('d-m-Y', strtotime($data->created_at));
                        })
                        ->addColumn('explanation', function ($data) {
                            return $data->explanation;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "semua") {

                    return DataTables::of($this->showAll($id, $dateStart, $dateEnd))
                        ->addIndexColumn()
                        ->addColumn('name', function ($data) {
                            return $data->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->deskripsi;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->category;
                        })
                        ->addColumn('total', function ($data) {
                            $dataAmount =  number_format($data->total);
                            return $dataAmount;
                        })
                        ->make(true);
                }
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                // where type == last month dateStart = month , dateEnd = year
                $dateStart = Carbon::now()->subMonth()->firstOfMonth()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d H:i:s');
                $id = $req->id;
                $type = $req->date_type;
                $category = $req->category;

                if ($req->category == "1") {
                    return DataTables::of($this->expenseGeneral($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "2") {

                    return DataTables::of($this->productMaterialExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('po_date', function ($data) {
                            return date('d-m-Y', strtotime($data->po_date));
                        })
                        ->addColumn('product_material', function ($data) {
                            return $data->productMaterial->name;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->total_amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('payroll_date', function ($data) {
                            return date('d-m-Y', strtotime($data->payroll_date));
                        })
                        ->addColumn('user', function ($data) {
                            return $data->user->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('period', function ($data) {
                            return $data->period;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if (
                    $req->category == "4" ||
                    $req->category == "5" ||
                    $req->category == "6" ||
                    $req->category == "7"
                ) {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $category))
                        ->addIndexColumn()
                        ->editColumn('created_at', function ($data) {
                            return date('d-m-Y', strtotime($data->created_at));
                        })
                        ->addColumn('explanation', function ($data) {
                            return $data->explanation;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "semua") {

                    return DataTables::of($this->showAll($id, $dateStart, $dateEnd))
                        ->addIndexColumn()
                        ->addColumn('name', function ($data) {
                            return $data->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->deskripsi;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->category;
                        })
                        ->addColumn('total', function ($data) {
                            $dataAmount =  number_format($data->total);
                            return $dataAmount;
                        })
                        ->make(true);
                }
            }
            // where this year
            else if ($req->date_type == "year") {
                // where type == year dateStart = year and dateEnd = null
                $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
                $id = $req->id;
                $type = $req->date_type;

                if ($req->category == "1") {
                    return DataTables::of($this->expenseGeneral($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "2") {

                    return DataTables::of($this->productMaterialExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('po_date', function ($data) {
                            return date('d-m-Y', strtotime($data->po_date));
                        })
                        ->addColumn('product_material', function ($data) {
                            return $data->productMaterial->name;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->total_amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id, $dateStart, $dateEnd, $type))
                        ->addIndexColumn()
                        ->editColumn('payroll_date', function ($data) {
                            return date('d-m-Y', strtotime($data->payroll_date));
                        })
                        ->addColumn('user', function ($data) {
                            return $data->user->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('period', function ($data) {
                            return $data->period;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if (
                    $req->category == "4" ||
                    $req->category == "5" ||
                    $req->category == "6" ||
                    $req->category == "7"
                ) {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $category))
                        ->addIndexColumn()
                        ->editColumn('created_at', function ($data) {
                            return date('d-m-Y', strtotime($data->created_at));
                        })
                        ->addColumn('explanation', function ($data) {
                            return $data->explanation;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->description;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->expenseCategory->name;
                        })
                        ->addColumn('total_amount', function ($data) {
                            $dataAmount =  number_format($data->amount);
                            return $dataAmount;
                        })

                        ->make(true);
                } else if ($req->category == "semua") {

                    return DataTables::of($this->showAll($id, $dateStart, $dateEnd))
                        ->addIndexColumn()
                        ->addColumn('name', function ($data) {
                            return $data->name;
                        })
                        ->addColumn('description', function ($data) {
                            return $data->deskripsi;
                        })
                        ->addColumn('category', function ($data) {
                            return $data->category;
                        })
                        ->addColumn('total', function ($data) {
                            $dataAmount =  number_format($data->total);
                            return $dataAmount;
                        })
                        ->make(true);
                }
            }
        } catch (\Exception $e) {

            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Summary
    public function getSummary(Request $req)
    {
        try {

            $table = null;
            if ($req->category == 1) {
                $table = CashFlow::where('is_debit', 0);
            } else if ($req->category == 2) {
                $table = new Po;
            } else if ($req->category == 3) {
                $table = new Payroll;
            } else if (
                $req->category == 4 ||
                $req->category == 5 ||
                $req->category == 6 ||
                $req->category == 7
            ) {
                $table = new Expense;
            }
            $data = ExpenseReportHelper::getSummary($table, $req->date_type, $req->dateStart, $req->dateEnd, $req->outlet_id);
            if ($req->category == 2) {
                $data = $data->sum('total_amount');
            } else {
                $data = $data->sum('amount');
            }

            // Return Response JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Aggregates Value From Expense Category
    public function getAggregateValue(Request $req)
    {
        try {

            // Get Max From Helper
            $aggregate = ExpenseReportHelper::getMaxOrMinCategory(
                $req->date_type,
                $req->dateStart,
                $req->dateEnd,
                $req->outlet_id
            );

            // Return Response JSON
            return response()->json($aggregate);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function expenseAll(Request $req)
    {
        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "custom") {
            $dateStart = Carbon::parse($req->dateStart)
                ->startOfDay()
                ->toDateTimeString();

            $dateEnd = Carbon::parse($req->dateEnd)
                ->endOfDay()
                ->toDateTimeString();
        }

        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "custom") {
            $dateStart = Carbon::parse($req->dateStart)
                ->startOfDay()
                ->toDateTimeString();

            $dateEnd = Carbon::parse($req->dateEnd)
                ->endOfDay()
                ->toDateTimeString();
        }

        $general = CashFlow::selectRaw('cash_flows.name as name,cash_flows.amount as total, expense_categories.name as category, cash_flows.name as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'cash_flows.expense_category_id')
            ->where('cash_flows.outlet_id', $req->id)->whereBetween('cash_flows.created_at', [$dateStart, $dateEnd]);

        $material = Po::selectRaw('expense_categories.name as name,po.total_amount as total, expense_categories.name as category, product_materials.name as deskripsi ')
            ->join('expense_categories', 'expense_categories.id', '=', 'po.expense_category_id')
            ->join('product_materials', 'product_materials.id', '=', 'po.product_material_id')
            ->where('po.outlet_id', $req->id)
            ->whereBetween('po_date', [$dateStart, $dateEnd]);

        $payroll = Payroll::selectRaw('expense_categories.name as name,payrolls.amount as total,expense_categories.name as category ,users.name as deskripsi')
            ->join('expense_categories', 'expense_categories.id', '=', 'payrolls.expense_category_id')
            ->join('users', 'users.id', '=', 'payrolls.user_id')
            ->where('payrolls.outlet_id', $req->id)
            ->whereBetween('payrolls.created_at', [$dateStart, $dateEnd]);

        $internet = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deksripsi ')
            ->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $req->id)
            ->where('expenses.expense_category_id', 4)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $stationary = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deksripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $req->id)
            ->where('expenses.expense_category_id', 5)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $operational = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deksripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $req->id)
            ->where('expenses.expense_category_id', 6)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $electronic = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deksripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', $req->id)
            ->where('expenses.expense_category_id', 7)
            ->whereBetween('expenses.created_at', [$dateStart, $dateEnd])
            ->union($general)
            ->union($material)
            ->union($payroll)
            ->union($internet)
            ->union($stationary)
            ->union($operational)
            ->get();


        return response()->json($electronic);
    }


    // Get Expense Report Data
    public function getExpenseReport(Request $req)
    {
        try {

            $table = null;
            if ($req->category == 1) {
                $table = new CashFlow;
            } else if ($req->category == 2) {
                $table = new Po;
            } else if ($req->category == 3) {
                $table = new Payroll;
            } else if (
                $req->category == 4 ||
                $req->category == 5 ||
                $req->category == 6 ||
                $req->category == 7
            ) {
                $table = new Expense;
            }
            $table->where('outlet_id', $req->outlet_id);
            $data = ExpenseReportHelper::getExpenseReport($table, $req->date_type, $req->dateStart, $req->dateEnd, $req->outlet_id);

            // Return Response JSON
            return response()->json($data->sum('amount'));
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
