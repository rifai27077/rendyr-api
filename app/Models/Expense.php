<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'expenses';

    // Mass Assignment
    protected $guarded = [];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function expenseCategory()
    {
        return $this->belongsTo(ExpenseCategory::class)->withDefault([
            'name' => '-'
        ]);
    }

    public function expenseCategoryWithTrashed()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id')->withTrashed();
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'fund_resource');
    }

}
