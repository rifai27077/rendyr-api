<?php

namespace App\Rules;

use App\Models\ProductMaterial;
use Illuminate\Contracts\Validation\Rule;

class QuantityIsDecimal implements Rule
{

    private $productMaterialId;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($productMaterialId)
    {
        $this->productMaterialId = $productMaterialId;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $quantityMod = fmod($value, 1);
        if ($quantityMod !== 0.00) {
            $productMaterial = ProductMaterial::find($this->productMaterialId);
            if ($productMaterial) {
                if ($productMaterial->is_retail == 0) {
                    return true;
                } else {
                    $isAllowDecimal = $productMaterial->productThroughProductXProductMaterial->allow_quote_quantity;
                    return $isAllowDecimal == 1 ? true : false;
                }
            }
        } else {
            return true;
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Produk ini tidak mendukung transaksi dengan kuantitas decimal / koma';
    }
}
