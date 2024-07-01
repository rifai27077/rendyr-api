<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseCategory extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'expense_categories';

    // Mass Assignment 
    protected $guarded = [];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function expense()
    {
        return $this->hasMany(Expense::class);
    }
    public function payroll()
    {
        return $this->hasMany(Payroll::class);
    }
    public function po()
    {
        return $this->hasMany(Po::class);
    }
    public function cashFlow()
    {
        return $this->hasMany(CashFlow::class);
    }
}