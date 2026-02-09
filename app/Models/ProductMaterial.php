<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductMaterial extends Model
{

    // Menggunakan Factory
    use HasFactory;

    // Menggunakan Soft Deletes
    use SoftDeletes;

    // Definisikan Table
    protected $table = 'product_materials';

    // Mass Assignment
    protected $guarded = [];


    /**
     * Eloquent Relation
     */

    // Belongs
    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function uom()
    {
        return $this->belongsTo(Uom::class);
    }


    // Has
    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function inventoryWithTrashed()
    {
        return $this->hasOne(Inventory::class)->withTrashed();
    }

    public function po()
    {
        return $this->hasMany(Po::class);
    }

    public function productMaterialUnits()
    {
        return $this->hasMany(ProductMaterialUnit::class);
    }

    public function purchaseOrder()
    {
        return $this->hasMany(Po::class)->orderBy('created_at', 'DESC');
    }

    public function productXProductMaterial()
    {
        return $this->hasOne(ProductXProductMaterial::class);
    }

    public function manualInventory()
    {
        return $this->hasOneThrough(
            Inventory::class,
            ProductXProductMaterial::class,
            'product_id',           // Foreign key on product_x_product_material
            'product_material_id',  // Foreign key on inventories
            'id',                   // Local key on products
            'product_material_id'   // Local key on product_x_product_material
        );
    }


    public function productThroughProductXProductMaterial()
    {
        return $this->hasOneThrough(Product::class, ProductXProductMaterial::class, 'product_material_id', 'id', 'id', 'product_id');
    }

    public function productsThroughProductXProductMaterial()
    {
        return $this->hasManyThrough(Product::class, ProductXProductMaterial::class, 'product_material_id', 'id', 'id', 'product_id');
    }

    public function productThroughProductXProductMaterialManageStock()
    {
        return $this->hasOneThrough(Product::class, ProductXProductMaterial::class, 'product_material_id', 'id', 'id', 'product_id')->where([
            ['maintain_stock', 1],
            ['is_retail', 1]
        ]);
    }

    public function productRecipeWithStockThroughProductXProductMaterialManageStock()
    {
        return $this->hasOneThrough(Product::class, ProductXProductMaterial::class, 'product_material_id', 'id', 'id', 'product_id')->where([
            ['maintain_stock', 1],
            ['is_retail', 0]
        ]);
    }

    public function saleOrders()
    {
        return $this->hasMany(SaleOrder::class);
    }

    public function stockJournals()
    {
        return $this->hasMany(StockJournal::class);
    }
}
