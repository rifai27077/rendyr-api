<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;

class ExpenseController extends Controller
{

    // Validations
    public function validation($req)
    {
        $rules = [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'explanation' => 'required|min:3',
            'amount' => 'required',
            'fund_resource' => 'required',
            'expense_category_id' => 'required',
            'expense_date' => 'required|date',
            'description' => 'nullable',
        ];
        if ($req->expense_category_id == 0) {
            $rules['expense_category_name'] = 'required';
        }
        return Validator::make($req->all(), $rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka'
        ], [
            'explanation' => 'keterangan',
            'expense_date' => 'tanggal',
            'expense_category_id' => 'kategori',
            'expense_category_name' => 'kategori',
            'amount' => 'jumlah',
            'fund_resource' => 'sumber dana'
        ]);
    }

    // Index Page
    public function index(Request $req)
    {
        // dd( Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s') );
        $data = Expense::where('outlet_id', $req->outlet_id);
        // $data = Expense::where('outlet_id', $req->outlet_id)->whereHas('expenseCategory', function (Builder $query) {
        //     $query->where('is_general', 1);
        // });

        if ($req->has('endDate') && $req->has('startDate')) {
            // $data->whereBetween('expense_date', [$req->startDate && $req->endDate]);
            $data->where('created_at', '>=', Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'))->where('created_at', '<=', Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s'));
        }

        // Return DataTable
        // return DataTables::of($data->orderBy('expense_date', 'DESC')->get())
        return DataTables::of($data->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'expense';
                $outlet_id = $req->outlet_id;
                return view('component.expense_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('expense_category', function ($data) {
                if ($data->expenseCategory) {
                    return $data->expenseCategory->name ?? '';
                }
                return $data->expense_category_name;
            })
            ->addColumn('fund_resource_display', function ($data) {
                $fund_resource = "";
                if($data->fund_resource == 0){
                    $fund_resource = "Cash";
                }else{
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
            ->rawColumns(['action'])
            ->make(true);
    }
    // Index Page
    public function history(Request $req,$id)
    {
        $data = Expense::where('outlet_id', $req->outlet_id)->where('fund_resource',$id);
        // $data = Expense::where('outlet_id', $req->outlet_id)->whereHas('expenseCategory', function (Builder $query) {
        //     $query->where('is_general', 1);
        // });

        if ($req->endDate && $req->startDate) {
            // $data->whereBetween('expense_date', [$req->startDate && $req->endDate]);
            $data->where('created_at', '>=', Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'))->where('created_at', '<=', Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s'));
        }

        // Return DataTable
        // return DataTables::of($data->orderBy('expense_date', 'DESC')->get())
        return DataTables::of($data->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'expense';
                $outlet_id = $req->outlet_id;
                return view('component.expense_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('expense_category', function ($data) {
                return $data->expenseCategory->name;
            })
            ->addColumn('fund_resource_display', function ($data) {
                $fund_resource = "";
                if($data->fund_resource == 0){
                    $fund_resource = "Cash";
                }else{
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
            ->rawColumns(['action'])
            ->make(true);
    }
    public function summary(Request $req,$id)
    {
        // dd($req->outlet_id);
        $data = Expense::where('fund_resource',$id)->where('outlet_id', $req->outlet_id);
        // $data = Expense::where('outlet_id', $req->outlet_id)->whereHas('expenseCategory', function (Builder $query) {
        //     $query->where('is_general', 1);
        // })->selectRaw('SUM(amount) as amount');

        if ($req->endDate && $req->startDate) {
            // $data->whereBetween('expense_date', [$req->startDate && $req->endDate]);
            $data->where('created_at', '>=', Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'))->where('created_at', '<=', Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s'));
        }
        $data = $data->selectRaw('SUM(amount) as amount')->get();

        return response()->json($data);
    }


    // Get All Expense Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = Expense::whereId($req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Row Data
    public function get($id)
    {
        try {

            // Query Data
            $data = Expense::whereId($id)->first();

            if($data){
                if($data->fund_resource == 0){
                    $data->fund_resource_display = "Cash";
                }else{
                    $data->fund_resource_display = $data->paymentMethod->name ?? '';
                }
            }

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart Data
    public function getChartCategories($outletId, Request $req)
    {
        try {

            $month = Carbon::now()->format('m');
            $year = Carbon::now()->format('Y');

            $expenseCategories = ExpenseCategory::where('is_general', 1)->get();

            // Query Data
            $expense = Expense::where('outlet_id', $outletId);

            if ($req->time_series == 'lastweek') {
                $now = Carbon::now();
                $expense = $expense->where('expense_date', '>=', $now->subDays(7));
            }

            if ($req->time_series == 'month') {
                $expense = $expense->whereMonth('expense_date', $month);
            }

            if ($req->time_series == 'year') {
                $expense = $expense->whereYear('expense_date', $year);
            }

            $expense = $expense->selectRaw('SUM(amount) as total_amount, expense_category_id')
                ->groupBy('expense_category_id');
            $expense = $expense->get();


            $data = ['value' => [], 'data' => $expense->pluck('total_amount', 'expense_category_id'), 'categories' => $expenseCategories->pluck('name'), 'expense_category_id' => $expenseCategories->pluck('id')];
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart Data
    public function getChartTimeSeries($outletId, Request $req)
    {
        try {

            $now = Carbon::now();
            $month = Carbon::now()->format('m');
            $year = Carbon::now()->format('Y');

            $expenseCategories = ExpenseCategory::where('is_general', 1)->get();

            // Query Data
            $categories = "";
            $newCategories = "";

            $expense = Expense::where('outlet_id', $outletId);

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

            if ($req->time_series == 'year') {
                $categories = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $categories = $categories;

                $expense = $expense->where('expense_date', '>=', Carbon::now()->startOfYear())
                    ->where('expense_date', '<=', Carbon::now()->endOfYear());

                $expense = $expense->select(
                    "id",
                    DB::raw("(sum(amount)) as total_amount"),
                    DB::raw("(DATE_FORMAT(expense_date, '%m')) as expense_date")
                )
                    ->orderBy('expense_date')
                    ->groupBy(DB::raw("DATE_FORMAT(expense_date, '%m-%Y')"));
            }

            $expense = $expense->get();

            $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
            $monthNumber = $monthNumber;

            $data = ['value' => [], 'month_number' => $monthNumber, 'data' => $expense->pluck('total_amount', 'expense_date'), 'categories' => $categories, 'expense_category_id' => $expenseCategories->pluck('id')];
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {
            // Query Insert Data
            $expense = new Expense();
            $expense->outlet_id = $req->outlet_id;
            $expense->expense_category_id = $req->expense_category_id;
            if ($req->expense_category_id == 0) {
                $expense->expense_category_name = $req->expense_category_name;
            }
            $expense->explanation = $req->explanation;
            $expense->description = $req->has('description') ? $req->description : null;
            $expense->amount = str_replace(['.', ','], ['', ''], $req->amount);
            $expense->fund_resource = $req->fund_resource;
            $expense->expense_date = $req->expense_date;
            $expense->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $expense->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Data
            $expense = Expense::whereId($id)->first();
            $expense->outlet_id = $req->outlet_id;
            $expense->expense_category_id = $req->expense_category_id;
            if ($req->expense_category_id == 0) {
                $expense->expense_category_name = $req->expense_category_name;
            } else {
                $expense->expense_category_name = '';
            }
            $expense->explanation = $req->explanation;
            $expense->description = $req->has('description') ? $req->description : $expense->description;
            $expense->amount = str_replace(['.', ','], ['', ''], $req->amount);
            $expense->fund_resource = $req->fund_resource;
            $expense->expense_date = $req->expense_date;
            $expense->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $expense->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Data
            Expense::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
