<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;

class ExpenseController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = Expense::with('expenseCategory:id,name')
            ->select('expenses.*')
            ->where('expenses.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter date
        if ($req->has('endDate') && $req->has('startDate') && $req->endDate != '' && $req->startDate != '') {
            // 1. Tambahkan waktu 00:00:00 ke startDate untuk memastikan filter dimulai dari awal hari.
            $startDate = $req->startDate . ' 00:00:00';

            // 2. Tambahkan waktu 23:59:59 ke endDate untuk memastikan filter mencakup hingga detik terakhir hari itu.
            $endDate = $req->endDate . ' 23:59:59';

            $data = $data->where('expenses.expense_date', '>=', $startDate)
                ->where('expenses.expense_date', '<=', $endDate);
        }
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('expenses.id', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('fund_resource_display', function ($data) {
                $fund_resource = "";
                if ($data->fund_resource == 0) {
                    $fund_resource = "Cash";
                } else {
                    $fund_resource = $data->paymentMethod->name ?? '';
                }
                return $fund_resource;
            })
            ->editColumn('expense_date', function ($data) {
                return date('d-m-Y', strtotime($data->expense_date));
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('amount', function ($data) {
                return 'Rp ' . number_format($data->amount, 0, null, '.');
            })
            ->make(true);
    }

    // history datatable
    public function history(Request $req, $id)
    {
        $data = Expense::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['fund_resource', $id]
        ]);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->endDate != '' && $req->startDate != '') {
            $data = $data->whereDate('expense_date', '>=', $req->startDate)
                ->whereDate('expense_date', '<=', $req->endDate);
        }
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('expense_category', function ($data) {
                return $data->expenseCategory->name;
            })
            ->addColumn('fund_resource_display', function ($data) {
                $fund_resource = "";
                if ($data->fund_resource == 0) {
                    $fund_resource = "Cash";
                } else {
                    $fund_resource = $data->paymentMethod->name ?? '';
                }
                return $fund_resource;
            })
            ->editColumn('expense_date', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->editColumn('amount', function ($data) {
                return 'Rp ' . number_format($data->amount, 0, null, '.');
            })
            ->make(true);
    }

    // data summary
    public function summary(Request $req, $id)
    {
        $data = Expense::where('fund_resource', $id)->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter date
        if ($req->has('startDate') && $req->has('endDate') && $req->endDate != '' && $req->startDate != '') {
            $data = $data->whereDate('expense_date', '>=', $req->startDate)
                ->whereDate('expense_date', '<=', $req->endDate);
        }
        $data = $data->selectRaw('SUM(amount) as amount')->get();
        // response
        return response()->json($data);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = Expense::whereId($req->outlet_id)->get();
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = Expense::find($id);
        if (!$data)
            return response()->make('', 204);
        if ($data->fund_resource == 0) $data->fund_resource_display = "Cash";
        else $data->fund_resource_display = $data->paymentMethod->name ?? '';
        // response
        return response()->json($data);
    }

    // chart by categories
    public function getChartCategories($outletId, Request $req)
    {
        $month = Carbon::now()->format('m');
        $year = Carbon::now()->format('Y');
        $expenseCategories = ExpenseCategory::where('is_general', 1)->where('outlet_id', $outletId)->get();
        $expense = Expense::where('outlet_id', $outletId);
        if ($req->has('time_series')) {
            // weekly
            if ($req->time_series == 'lastweek') {
                $now = Carbon::now();
                $expense = $expense->where('expense_date', '>=', $now->subDays(7));
            }
            // monthly
            if ($req->time_series == 'month') {
                $expense = $expense->whereMonth('expense_date', $month);
            }
            // annual
            if ($req->time_series == 'year') {
                $expense = $expense->whereYear('expense_date', $year);
            }
        }
        $expense = $expense->selectRaw('SUM(amount) as total_amount, expense_category_id')
            ->groupBy('expense_category_id')
            ->get();
        // response
        $data = ['value' => [], 'data' => $expense->pluck('total_amount', 'expense_category_id'), 'categories' => $expenseCategories->pluck('name'), 'expense_category_id' => $expenseCategories->pluck('id')];
        return response()->json($data);
    }

    // chart by time
    public function getChartTimeSeries($outletId, Request $req)
    {
        $now = Carbon::now();
        $expenseCategories = ExpenseCategory::where('is_general', 1)->get();
        $categories = "";
        $expense = Expense::where('outlet_id', $outletId);
        if ($req->has('time_series')) {
            // weekly
            if ($req->time_series == 'lastweek') {
                $categories = CarbonPeriod::create(Carbon::now()->subDays(5)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
                $categories = $categories->toArray();
                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }
                $expense = $expense->where('expense_date', '>=', $now->subDays(7));
                $expense = $expense->selectRaw('SUM(amount) as total_amount, (DATE_FORMAT(expense_date, "%Y-%m-%d")) as expense_date')
                    ->groupBy('expense_date');
            }
            // monthly
            if ($req->time_series == 'month') {
                $categories = CarbonPeriod::create(Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d'));
                $categories = $categories->toArray();
                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }
                $expense = $expense->where('expense_date', '>=', Carbon::now()->startOfMonth())
                    ->where('expense_date', '<=', Carbon::now()->endOfMonth());
                $expense = $expense->selectRaw('SUM(amount) as total_amount, (DATE_FORMAT(expense_date, "%Y-%m-%d")) as  expense_date')
                    ->groupBy('expense_date');
            }
            // annual
            if ($req->time_series == 'year') {
                $categories = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $categories = $categories;
                $expense = $expense->where('expense_date', '>=', Carbon::now()->startOfYear())
                    ->where('expense_date', '<=', Carbon::now()->endOfYear());
                $expense = $expense->select(
                    "id",
                    DB::raw("(sum(amount)) as total_amount"),
                    DB::raw("(DATE_FORMAT(expense_date, '%m')) as expense_date")
                )->orderBy('expense_date')
                    ->groupBy(DB::raw("DATE_FORMAT(expense_date, '%m-%Y')"));
            }
        }
        $expense = $expense->get();
        $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
        $monthNumber = $monthNumber;
        // response
        $data = ['value' => [], 'month_number' => $monthNumber, 'data' => $expense->pluck('total_amount', 'expense_date'), 'categories' => $categories, 'expense_category_id' => $expenseCategories->pluck('id')];
        return response()->json($data);
    }

    // store
    public function store(ExpenseRequest $req)
    {
        $expense = new Expense();
        $expense->outlet_id = $req->outlet_id;
        $expense->expense_category_id = $req->expense_category_id;
        if ($req->expense_category_id == 0)
            $expense->expense_category_name = $req->expense_category_name;
        $expense->explanation = $req->explanation;
        $expense->amount = str_replace(['.', ','], ['', ''], $req->amount);
        $expense->fund_resource = $req->fund_resource;
        $expense->expense_date = $req->expense_date;
        $expense->description = $req->has('description') ? $req->description : null;
        $expense->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $expense->id
        ]);
    }

    // update
    public function update(ExpenseRequest $req, $id)
    {
        $expense = Expense::find($id);
        if (!$expense)
            return response()->make('', 204);
        $expense->outlet_id = $req->outlet_id;
        $expense->expense_category_id = $req->expense_category_id;
        if ($req->expense_category_id == 0) $expense->expense_category_name = $req->expense_category_name;
        else $expense->expense_category_name = '';
        $expense->explanation = $req->explanation;
        $expense->amount = str_replace(['.', ','], ['', ''], $req->amount);
        $expense->fund_resource = $req->fund_resource;
        $expense->expense_date = $req->expense_date;
        $expense->description = $req->has('description') ? $req->description : $expense->description;
        $expense->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $expense->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $expense = Expense::find($id);
        if (!$expense)
            return response()->make('', 204);
        $expense->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }
}
