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

class ExpenseReportController extends Controller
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

        if ($type == "thisMonth") {
            $data = CashFlow::with('expenseCategory')->where('outlet_id', $id)->whereMonth('created_at', $dateStart)->whereYear('created_at', $dateEnd)->get();
        } else if ($type == "year") {
            $data = CashFlow::with('expenseCategory')->where('outlet_id', $id)->whereYear('created_at', $dateStart)->get();
        } else if ($type == "lastMonth") {
            $data = CashFlow::with('expenseCategory')->where('outlet_id', $id)->whereMonth('created_at', $dateStart)->whereYear('created_at', $dateEnd)->get();
        } else {
            $data = CashFlow::with('expenseCategory')->where('outlet_id', $id)->whereBetween('created_at', [$dateEnd, $dateStart])->get();
        }

        // Return Response JSON
        return $data;
    }

    public function productMaterialExpense($id, $dateStart, $dateEnd, $type)
    {

        if ($type == "thisMonth") {
            $data = Po::with('productMaterial', 'expenseCategory')->where('outlet_id', $id)
                ->whereMonth('created_at', $dateStart)->whereYear('created_at', $dateEnd)->get();
        } else if ($type == "lastMonth") {
            $data = Po::with('productMaterial', 'expenseCategory')->where('outlet_id', $id)
                ->whereMonth('created_at', $dateStart)->whereYear('created_at', $dateEnd)->get();
        } else if ($type == "year") {
            $data = Po::with('productMaterial', 'expenseCategory')->where('outlet_id', $id)->whereYear('created_at', $dateStart)->get();
        } else {
            $data = Po::with('productMaterial', 'expenseCategory')->where('outlet_id', $id)
                ->whereBetween('created_at', [$dateStart, $dateEnd])->get();
        }

        return $data;
    }

    public function payrollExpense($id)
    {
        $data = Payroll::with('user,expenseCategory')
            ->where('outlet_id', $id)->get();

        return $data;
    }

    public function otherExpense($id, $dateStart, $dateEnd, $type)
    {
        if ($type == "thisMonth") {
            $data = Expense::with('expenseCategory')->where('outlet_id', $id)
                ->whereMonth('created_at', $dateStart)->whereYear('created_at', $dateEnd)->get();
        } else if ($type == "lastMonth") {
            $data = Expense::with('expenseCategory')->where('outlet_id', $id)
                ->whereMonth('created_at', $dateStart)->whereYear('created_at', $dateEnd)->get();
        } else if ($type == "year") {
            $data = Expense::with('expenseCategory')->where('outlet_id', $id)
                ->whereYear('created_at', $dateStart)->get();
        } else {
            $data = Expense::with('expenseCategory')->where('outlet_id', $id)
                ->whereBetween('created_at', [$dateStart, $dateEnd])->get();
        }


        return $data;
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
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
                            $dataAmount =  "Rp " . $data->total_amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "4") {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                }
            }
            // Where last 7 days
            else if ($req->date_type == "days") {
                $dateStart = Carbon::now();
                $dateEnd =  Carbon::now()->subDays(7);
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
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
                            $dataAmount =  "Rp " . $data->total_amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "4") {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                }
            }
            // Where This Month
            else if ($req->date_type == "thisMonth") {
                // where type == this month dateStart = month , dateEnd = year
                $dateStart = Carbon::now()->format('m');
                $dateEnd =  Carbon::now()->format('Y');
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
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
                            $dataAmount =  "Rp " . $data->total_amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "4") {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                }
            }
            // where last month
            else if ($req->date_type == "lastMonth") {
                // where type == last month dateStart = month , dateEnd = year
                $dateStart = Carbon::now()->subMonth()->format('m');
                $dateEnd =  Carbon::now()->format('Y');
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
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
                            $dataAmount =  "Rp " . $data->total_amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "4") {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                }
            }
            // where this year
            else if ($req->date_type == "year") {
                // where type == year dateStart = year and dateEnd = null
                $dateStart = Carbon::now()->format('Y');
                $dateEnd =  null;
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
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
                            $dataAmount =  "Rp " . $data->total_amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "4") {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                }
            }
            // where today 
            else {

                $dateStart = Carbon::now()->subDays()->format('Y-m-d') . " " . "23:59:59";
                $dateEnd =  Carbon::now()->format('Y-m-d') . " " . "00:00:00";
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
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
                            $dataAmount =  "Rp " . $data->total_amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "3") {

                    return DataTables::of($this->payrollExpense($id))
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
                            $dataAmount =  "Rp " . $data->amount;
                            return $dataAmount;
                        })
                        ->removeColumn('id')
                        ->make(true);
                } else if ($req->category == "4") {

                    return DataTables::of($this->otherExpense($id, $dateStart, $dateEnd, $type))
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
                            $dataAmount =  "Rp " . number_format($data->amount, null, null, '.');
                            return $dataAmount;
                        })
                        ->removeColumn('id')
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
                $table = new CashFlow;
            } else if ($req->category == 2) {
                $table = new Po;
            } else if ($req->category == 3) {
                $table = new Payroll;
            } else if ($req->category == 4) {
                $table = new Expense;
            }
            $table->where('outlet_id', $req->outlet_id);
            $data = ExpenseReportHelper::getSummary($table, $req->date_type, $req->dateStart, $req->dateEnd);

            // Return Response JSON
            return response()->json($data->sum('amount'));
            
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
            } else if ($req->category == 4) {
                $table = new Expense;
            }
            $table->where('outlet_id', $req->outlet_id);
            $data = ExpenseReportHelper::getExpenseReport($table, $req->date_type, $req->dateStart, $req->dateEnd);

            // Return Response JSON
            return response()->json($data->sum('amount'));
            
        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}
