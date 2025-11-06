<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayrollRequest;
use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = Payroll::with('user:id,name')->where('payrolls.outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter search
        if ($req->has('search') && $req->search != '') {
            $data = $data->whereHas('user', function (Builder $query) use ($req) {
                $query->where('name', 'LIKE', "%$req->search%");
            });
        }
        // filter periode
        if ($req->has('date_type')) {
            $dateStart = '';
            $dateEnd = '';
            if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "custom") {
                if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                    $dateStart = $req->startDate;
                    $dateEnd = $req->endDate;
                }
            }
            if ($dateStart != '' && $dateEnd != '')
                $data = $data->where('payroll_date', '>=', $dateStart)
                    ->where('payroll_date', '<=', $dateEnd);
        }
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('user_name', function ($data) {
                return $data->user->name ?? '';
            })
            ->addColumn('payroll_date_real', function ($data) {
                return $data->payroll_date ?? '';
            })
            ->editColumn('payroll_date', function ($data) {
                return date('d-m-Y', strtotime($data->payroll_date));
            })
            ->editColumn('period', function ($data) {
                return date('F', strtotime($data->payroll_date));
            })
            ->editColumn('amount', function ($data) {
                return 'Rp ' . number_format($data->amount, 0, null, '.');
            })
            ->orderColumn('user_name', function ($query, $order) {
                $query->getQuery()->orders = [];
                $query->orderBy('user.name', $order);
            })
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = Payroll::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->get();
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = Payroll::with('user:id,name', 'user.userXRole.role')->find($id);
        // dd($data);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // store
    public function store(PayrollRequest $req)
    {
        return DB::transaction(function () use ($req) {
            foreach ($req->employees as $employee) {
                \Log::info($employee);
                $salaryAmount = Employee::select('salary')->where('user_id', $employee['id'])->first()->salary ?? 0;
                $payroll = new Payroll;
                $payroll->outlet_id = $req->outlet_id;
                $payroll->user_id = $employee['id'];
                $payroll->amount = isset($employee['salary']) ? str_replace(['.', ','], ['', ''], $employee['salary']) : $salaryAmount;
                $payroll->payroll_date = $req->payroll_date;
                $payroll->period = $payroll->payroll_date;
                $payroll->description = $req->has('description') ? $req->description : '';
                $payroll->save();
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $payroll->id
            ]);
        });
    }

    public function update($id, Request $req)
    {
        $payroll = Payroll::where('id', $id)->where('outlet_id', $req->outlet_id)->first();
        if (!$payroll)
            return response()->make('', 204);

        $payroll->outlet_id = $req->outlet_id;
        $payroll->user_id = $req->user_id;
        $payroll->amount = $req->has('amount') ? str_replace(['.', ','], ['', ''], $req->amount) : 0;
        $payroll->payroll_date = $req->payroll_date;
        $payroll->period = $payroll->payroll_date;
        $payroll->description = $req->has('description') ? $req->description : '';
        $payroll->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $payroll->id
        ]);
    }
}
