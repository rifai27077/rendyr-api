<?php

namespace App\Models;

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
        return $this->belongsTo(ProductCategory::class);
    }

    public function productImage()
    {
        return $this->belongsTo(ProductImage::class);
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
    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function orderDetail()
    {
        return $this->hasOne(OrderDetail::class);
    }

    public function po()
    {
        return $this->hasOne(Po::class);
    }

    public function productXProductMaterials()
    {
        return $this->hasMany(ProductXProductMaterial::class);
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
