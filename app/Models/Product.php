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

    protected $appends = [
        'stock',
        'manage_stock',
        'is_expired',
        'expired_date',
        'is_promo_expired',
        'has_commission',
        'product_category_name'
    ];


    public function getProductCategoryNameAttribute()
    {
        return $this->productCategory ? $this->productCategory->name : null;
    }

    public function getStockAttribute()
    {
        return ProductHelper::getStock($this);
    }

    public function getManageStockAttribute()
    {
        return $this->maintain_stock;
    }

    public function getExpiredDateAttribute()
    {
        $expiredDate = null;

        if ($this->is_bundle == 0) {
            // foreach ($this->productXProductMaterials ?? [] as $productXProductMaterial) {
            //     // $currentExpiredDate = optional($productXProductMaterial->productMaterial)->expired_date;
            //     $currentExpiredDate = optional(optional($productXProductMaterial)->productMaterial)->expired_date;
            //     if ($currentExpiredDate && $currentExpiredDate != "0000-00-00") {
            //         $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
            //     }
            // }
        } else if ($this->is_bundle == 1) {
            foreach ($this->parentProductBundle ?? [] as $value) {
                // foreach ($value->contentProduct->productXProductMaterials ?? [] as $productXProductMaterial) {
                //     // $currentExpiredDate = optional($productXProductMaterial->productMaterial)->expired_date;
                //     $currentExpiredDate = optional(optional($productXProductMaterial)->productMaterial)->expired_date;
                //     if ($currentExpiredDate && $currentExpiredDate != "0000-00-00") {
                //         $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                //     }
                // }
            }
        }

        if ($expiredDate) {
            return round((strtotime($expiredDate) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
        }

        return 0;
    }


    public function getIsExpiredAttribute()
    {
        $isExpired = false;

        if ($this->is_bundle == 0) {
            // foreach ($this->productXProductMaterials ?? [] as $productXProductMaterial) {
            //     // $currentExpiredDate = optional($productXProductMaterial->productMaterial)->expired_date;
            //     // $currentExpiredDate = optional(optional($productXProductMaterial)->productMaterial)->expired_date;
            //     // if ($currentExpiredDate && $currentExpiredDate != "0000-00-00") {
            //     //     $isExpired = true;
            //     // }
            // }
        } else if ($this->is_bundle == 1) {
            foreach ($this->parentProductBundle ?? [] as $value) {
                // foreach ($value->contentProduct->productXProductMaterials ?? [] as $productXProductMaterial) {
                //     // $currentExpiredDate = optional($productXProductMaterial->productMaterial)->expired_date;
                //     // $currentExpiredDate = optional(optional($productXProductMaterial)->productMaterial)->expired_date;
                //     // if ($currentExpiredDate && $currentExpiredDate != "0000-00-00") {
                //     //     $isExpired = true;
                //     // }
                // }
            }
        }

        return $isExpired;
    }


    public function getIsPromoExpiredAttribute()
    {
        if ($this->promo) {
            if (date('Y-m-d') > date('Y-m-d', strtotime($this->promo->end_date))) {
                $promoExpired = true;
                $this->promo->amount = 0;
            } else {
                $promoExpired = false;
            }
        } else $promoExpired = false;
        return $promoExpired;
    }

    public function getHasCommissionAttribute()
    {
        return $this->commissionXProducts->count() == 0 ? 0 : 1;
    }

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

    public function mainProductMaterial()
    {
        return $this->hasOne(ProductXProductMaterial::class, 'product_id')
            ->withTrashed()
            ->orderBy('id', 'asc');
            // ->with(['productMaterial.inventory']);
    }


    public function productXProductMaterials()
    {
        return $this->hasMany(ProductXProductMaterial::class);
    }


    public function productMaterial()
    {
        return $this->hasOneThrough(ProductMaterial::class, ProductXProductMaterial::class, 'product_id', 'id', 'id', 'product_material_id')
            ->where('is_retail', '1');
    }

    public function productXProductMaterialsWithTrashed()
    {
        return $this->hasMany(ProductXProductMaterial::class)->withTrashed();
    }

    public function getDefaultMaterialCount()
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
        return $this->productXProductVariances->count();
    }

    public function commissionXProducts()
    {
        return $this->hasMany(CommissionXProduct::class);
    }

    public function commissionXProductsCount()
    {
        return $this->hasMany(CommissionXProduct::class)->count();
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

    public function selectImportant()
    {
        return $this->select(
            'products.id',
            'products.outlet_id',
            'products.product_category_id',
            'products.promo_id',
            'products.selling_type_id',
            'products.is_bundle',
            'products.code',
            'products.image',
            'products.name',
            'products.brand_name',
            'products.uom_id',
            'products.uom_name',
            'products.maintain_stock',
            'products.allow_quote_price',
            'products.allow_quote_quantity',
            'products.is_service',
            'products.is_retail',
            'products.rate',
            'products.sales_price',
            'products.room_type',
            'products.description',
            'products.is_automatic_stock'
        );
    }
}
