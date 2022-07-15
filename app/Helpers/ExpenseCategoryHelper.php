<?php

namespace App\Helpers;

use App\Models\ExpenseCategory;

class ExpenseCategoryHelper
{

    // insert predefined expense_categories for new outlet
    public static function insertPredefinedData($outletId)
    {
        $expenseCategories = ExpenseCategory::where('outlet_id', 0)->get();
        $arr = [];
        foreach ($expenseCategories as $value) {
            array_push($arr, [
                'outlet_id' => $outletId,
                'name' => $value->name,
                'is_general' => $value->is_general,
                'description' => $value->description,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        ExpenseCategory::insert($arr);
    }

}
