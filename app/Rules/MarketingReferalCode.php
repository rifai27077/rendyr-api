<?php

namespace App\Rules;

use App\Models\ReferalCode;
use Illuminate\Contracts\Validation\Rule;

class MarketingReferalCode implements Rule
{

    private $outletId;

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
        $find = ReferalCode::where([
            ['outlet_id', $this->outletId],
            ['referal_code', $value]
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
        return 'Kode referal ini sudah dipakai';
    }

}
