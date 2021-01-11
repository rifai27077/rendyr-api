<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Outlet;

class OutletPin implements Rule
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

        if (Outlet::findOrFail($this->outletId)->outlet_pin == $value) {
            return true;
        } else {
            return false;
        }

    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Password Outlet Tidak Sesuai';
    }
}
