<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Lumen\Auth\Authorizable;
use Laravel\Passport\HasApiTokens;

class User extends Model implements AuthenticatableContract, AuthorizableContract
{
    use Authenticatable, Authorizable, HasFactory, SoftDeletes, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    // protected $fillable = [
    //     'name', 'description',
    // ];

    protected $guarded = [];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [
        'password',
    ];


    /**
     * Eloquent Relation
     */


    //  Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    // Has
    public function userXRole()
    {
        return $this->hasOne(UserXRole::class)->orderBy('created_at', 'DESC');
    }

    public function role() {
        return $this->hasOneThrough(Role::class, UserXRole::class, 'user_id', 'id', 'id', 'role_id');        
    }

    public function payroll()
    {
        return $this->hasMany(Payroll::class);
    }

    public function message()
    {
        return $this->hasMany(Message::class);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function stockOpname()
    {
        return $this->hasMany(StockOpname::class);
    }

    public function order()
    {
        return $this->hasOne(Order::class);
    }

    public function employeeCommission()
    {
        return $this->hasMany(EmployeeCommission::class)->orderBy('id', 'DESC');
    }

    public function commissionXEmployees()
    {
        return $this->hasMany(CommissionXEmployee::class, 'employee_id', 'id');
    }

    public function commissionXProduct()
    {        
        return $this->hasManyThrough(CommissionXProduct::class, CommissionXEmployee::class, 'employee_id', 'commission_id', 'id', 'commission_id');
    }

}
