<?php

namespace App\Rules;

use App\Models\ProductSimple;
use Illuminate\Contracts\Validation\Rule;

class ProductCode implements Rule
{

    private $outletId;
    private $id = 0;
    private $productName = "";

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($outletId, $id = 0)
    {
        $this->outletId = $outletId;
        $this->id = $id;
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
        $whereArr = [
            ['outlet_id', $this->outletId],
            ['code', $value]
        ];
        if ($this->id != 0)
            array_push($whereArr, ['id', '!=', $this->id]);

        $find = ProductSimple::select('id', 'name')
            ->where($whereArr)
            ->first();
        if ($find) {
            $this->productName = $find->name;
            return false;
        } else 
            return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return "Kode produk ini sudah dipakai oleh produk '" . $this->productName . "'";
    }
}
