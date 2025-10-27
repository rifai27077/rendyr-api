<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Uom extends Model
{

	// Menggunakan Factory
	use HasFactory;

	// Menggunakan Soft Deletes
	use SoftDeletes;

	// Definisikan Table
	protected $table = 'uom';

	// Mass Assignment 
	protected $guarded = [];


	/**
	 * Eloquent Relation
	 */


	// Has
	public function product_materials()
	{
		return $this->hasMany(ProductMaterial::class);
	}

	public function productMaterialUnit()
	{
		return $this->hasMany(ProductMaterialUnit::class);
	}

	public function inventories()
	{
		return $this->hasMany(Inventory::class);
	}

	public function subscriptionPackage()
	{
		return $this->hasMany(SubscriptionPackage::class);
	}

	public function outletXUom()
	{
		return $this->hasMany(OutletXUom::class);
	}

}
