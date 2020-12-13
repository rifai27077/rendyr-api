<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class PayrollController extends Controller
{

    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'user_id' => 'required|exists:App\Models\User,id',
            'expense_category_id' => 'required|exists:App\Models\ExpenseCategory,id',
            'amount' => 'required|numeric',
            'period' => 'required|date',
            'payroll_date' => 'required|date',
            'description' => 'nullable',
        ]);
    }

}