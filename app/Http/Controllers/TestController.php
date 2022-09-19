<?php

namespace App\Http\Controllers;

use App\Jobs\SeedExpenseCategoryJob;
use App\Jobs\SeedOutletMenuAccessJob;
use App\Jobs\SeedOutletXUomJob;
use App\Models\CashFlow;
use App\Models\Expense;
use App\Models\OrderDetail;
use App\Models\Outlet;
use App\Models\Payroll;
use App\Models\Po;
use App\Models\ProductXProductMaterial;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TestController extends Controller
{

    public function index(Request $req)
    {
        $dateStart = Carbon::now()->startOfWeek()->format('Y-m-d H:i:s');
        $dateEnd = Carbon::now()->endOfWeek()->format('Y-m-d H:i:s');

        // $general = CashFlow::selectRaw('cash_flows.name as name,cash_flows.amount as total, expense_categories.name as category, cash_flows.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'cash_flows.expense_category_id')
        //     ->where([
        //         ['cash_flows.outlet_id', 2],
        //         ['cash_flows.is_debit', 0]
        //     ])->whereBetween('cash_flows.created_at', [$dateStart, $dateEnd]);

        // $material = Po::selectRaw('expense_categories.name as name,po.total_amount as total, expense_categories.name as category, product_materials.name as deskripsi ')
        //     ->join('expense_categories', 'expense_categories.id', '=', 'po.expense_category_id')
        //     ->join('product_materials', 'product_materials.id', '=', 'po.product_material_id')
        //     ->where('po.outlet_id', 2)
        //     ->whereBetween('po_date', [$dateStart, $dateEnd]);

        // $payroll = Payroll::selectRaw('expense_categories.name as name,payrolls.amount as total,expense_categories.name as category ,users.name as deskripsi')
        //     ->join('expense_categories', 'expense_categories.id', '=', 'payrolls.expense_category_id')
        //     ->join('users', 'users.id', '=', 'payrolls.user_id')
        //     ->where('payrolls.outlet_id', 2)
        //     ->whereBetween('payrolls.created_at', [$dateStart, $dateEnd]);

        // $internet = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi ')
        //     ->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', 2)
        //     ->where('expenses.expense_category_id', 11)
        //     ->whereBetween('expenses.expense_date', [$dateStart, $dateEnd]);

        // $stationary = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', 2)
        //     ->where('expenses.expense_category_id', 5)
        //     ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        // $operational = Expense::selectRaw('expense_categories.name as name,expenses.amount as total, expense_categories.name as category, expenses.description as deskripsi')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
        //     ->where('expenses.outlet_id', 2)
        //     ->where('expenses.expense_category_id', 6)
        //     ->whereBetween('expenses.created_at', [$dateStart, $dateEnd]);

        $electronic = Expense::selectRaw('expense_categories.name as name,sum(expenses.amount) as total')->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.outlet_id', 2)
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

    public function getOutletDoesntHaveBilling()
    {
        $data = Outlet::select(
            'id',
            'company_id',
            'name',
            'store_type',
            'phone',
            'address',
            'interaction_status',
            'description',
        )
            ->with('owner:outlet_id,name,email,phone')
            ->doesntHave('billings');
        return response()->json(['query' => $data->toSql()]);
    }

    public function seedOutletMenuAccess()
    {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedOutletMenuAccessJob($outletId));
        }
        // for vendor
        dispatch(new SeedOutletMenuAccessJob(1));
        return response()->json('successfull');
    }

    public function seedExpenseCategory()
    {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedExpenseCategoryJob($outletId));
        }
        return response()->json('successfull');
    }

    public function seedOutletXUom()
    {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedOutletXUomJob($outletId));
        }
        return response()->json('successfull');
    }
}
