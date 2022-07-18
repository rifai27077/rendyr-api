<?php

namespace App\Http\Controllers;

use App\Jobs\SeedExpenseCategoryJob;
use App\Jobs\SeedOutletMenuAccessJob;
use App\Jobs\SeedOutletXUomJob;
use App\Models\Outlet;

class TestController extends Controller
{

    public function index()
    {
        return 'API TEST';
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

    public function seedExpenseCategory() {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedExpenseCategoryJob($outletId));
        }
        return response()->json('successfull');
    }

    public function seedOutletXUom() {
        $outletIds = Outlet::select('id')->where('id', '!=', 1)->get()->pluck('id');
        foreach ($outletIds as $outletId) {
            dispatch(new SeedOutletXUomJob($outletId));
        }
        return response()->json('successfull');
    }

}
