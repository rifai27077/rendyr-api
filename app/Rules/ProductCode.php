<?php

namespace App\Rules;

use App\Models\Product;
use Illuminate\Contracts\Validation\Rule;

class ProductCode implements Rule
{

    private $outletId;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($outletId)
    {
      $this->outletId = $outletId;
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
        $find = Product::where([
            ['outlet_id', $this->outletId],
            ['code', $value]
        ]);
        if ($find->count() != 0) {
            return false;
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
        return 'Kode produk ini sudah dipakai produk lain';
    }
}
