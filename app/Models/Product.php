<?php

namespace App\Models;

use App\Helpers\ProductHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'products';

    // Mass Assignment
    protected $guarded = [];

    // Default Attribute
    protected $attributes = [
        'is_sales' => 1
    ];

    protected $appends = ['stock'];

    /**
     * append attributes
     */

    public function getStockAttribute()
    {        
        return ProductHelper::getStock(null, $this->id);
    }

    /**
     * Eloquent Relation
     */

    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class)->withTrashed();
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public function sellingType()
    {
        return $this->belongsTo(SellingType::class);
    }


    // Has
    public function parentProductBundle()
    {
        return $this->hasMany(ProductXBundle::class, 'parent_product_id');
    }

    public function contentProductBundle()
    {
        return $this->hasOne(ProductXBundle::class, 'content_product_id');
    }

    public function orderDetail()
    {
        return $this->hasOne(OrderDetail::class);
    }

    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function productXProductMaterials()
    {
        return $this->hasMany(ProductXProductMaterial::class);
    }

    public function getDefaultMaterial()
    {
        return $this->hasManyThrough(ProductMaterial::class, ProductXProductMaterial::class, 'product_id', 'id', 'id', 'product_material_id')
            ->where('is_retail', '1')->count();
    }

    public function productXProductVariances()
    {
        return $this->hasMany(ProductXProductVariance::class);
    }

    public function variantCount()
    {
        return $this->hasMany(ProductXProductVariance::class)->count();
    }

    public function commissionXProducts()
    {
        return $this->hasMany(CommissionXProduct::class);
    }

    public function commissionXOnlineReseller()
    {
        return $this->hasManyThrough(CommissionXOnlineReseller::class, CommissionXProduct::class, 'product_id', 'id', 'id', 'commission_id');
    }

    public function sellingReturn()
    {
        return $this->hasMany(SellingReturn::class);
    }

    public function ExchangeReturn()
    {
        return $this->hasMany(ExchangeReturn::class);
    }

    public function commissionXEmployee()
    {
        return $this->hasManyThrough(CommissionXEmployee::class, CommissionXProduct::class, 'product_id', 'commission_id', 'id', 'commission_id');
    }

    public function commissions()
    {
        return $this->hasManyThrough(Commission::class, CommissionXProduct::class, 'product_id', 'id', 'id', 'commission_id');
    }


    /**
     * GetAttribute
     */

    public function getisSalesAttribute($attribute)
    {
        return $this->is_salesOptions()[$attribute];
    }

    public function is_salesOptions()
    {
        return [
            '1' => 'Ya',
            '0' => 'Tidak',
        ];
    }

}
