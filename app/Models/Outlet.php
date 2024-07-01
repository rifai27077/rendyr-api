<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Outlet extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'outlets';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */


    // Belongs
    public function city()
    {
        return $this->belongsTo(Region::class, 'city_id');
    }

    public function province()
    {
        return $this->belongsTo(Region::class, 'province_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function struct()
    {
        return $this->belongsTo(Struct::class);
    }

    public function companyReferal()
    {
        return $this->belongsTo(CompanyReferal::class, 'outlet_member_id');
    }

    // Has
    public function suppliers()
    {
        return $this->hasMany(Supplier::class);
    }

    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function sellingReturn()
    {
        return $this->hasMany(SellingReturn::class);
    }

    public function orderDeliveries()
    {
        return $this->hasMany(OrderDeliveries::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function customerTypes()
    {
        return $this->hasMany(CustomerType::class);
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function paymentTypes()
    {
        return $this->hasMany(PaymentType::class);
    }

    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }

    public function po()
    {
        return $this->hasMany(Po::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function productCategories()
    {
        return $this->hasMany(ProductCategory::class);
    }

    public function promo()
    {
        return $this->hasMany(Promo::class);
    }

    public function promoTypes()
    {
        return $this->hasMany(PromoType::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function owner()
    {
        return $this->hasOne(User::class)->where('is_owner', 1);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    public function userXRoles()
    {
        return $this->hasMany(UserXRole::class);
    }

    public function productXProductMaterials()
    {
        return $this->hasMany(ProductXProductMaterial::class);
    }

    public function tables()
    {
        return $this->hasMany(Tables::class);
    }

    public function mergedTables()
    {
        return $this->hasMany(MergedTable::class);
    }

    public function orderTables()
    {
        return $this->hasMany(OrderTable::class);
    }

    public function orderTypes()
    {
        return $this->hasMany(OrderType::class);
    }

    public function orderServices()
    {
        return $this->hasMany(OrderService::class);
    }

    public function expense()
    {
        return $this->hasMany(Expense::class);
    }

    public function expenseCategory()
    {
        return $this->hasMany(ExpenseCategory::class);
    }

    public function payroll()
    {
        return $this->hasMany(Payroll::class);
    }

    public function productXProductVariance()
    {
        return $this->hasMany(ProductXProductVariance::class);
    }

    public function productVariance()
    {
        return $this->hasMany(ProductVariance::class);
    }

    public function saleOrders()
    {
        return $this->hasMany(SaleOrder::class);
    }

    public function interactions()
    {
        return $this->hasMany(Interaction::class);
    }

    public function stockJournals()
    {
        return $this->hasMany(StockJournal::class);
    }

    public function billings()
    {
        return $this->hasMany(Billing::class);
    }

    public function paidBilling()
    {
        return $this->hasMany(Billing::class)
            ->select('id', 'outlet_id', 'workstate_id', 'subscription_package_id')
            ->where('workstate_id', 14)
            ->orderByDesc('created_at', 'DESC')
            ->limit(1);
    }

    public function pendingBilling()
    {
        return $this->hasMany(Billing::class)
            ->select('id', 'outlet_id')
            ->where([
                ['end_date', '>=', date('Y-m-d')],
                ['workstate_id', 12],
            ]);
    }

    public function latestBill()
    {
        return $this->hasOne(Billing::class)->latest();
    }

    public function outletMenuAccess()
    {
        return $this->hasOne(OutletMenuAccess::class);
    }

    public function featurePreset()
    {
        return $this->belongsTo(FeaturePreset::class, 'feature_preset');
    }

    public function mode()
    {
        return $this->belongsTo(Mode::class);
    }
}
