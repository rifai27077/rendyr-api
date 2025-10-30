<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Outlet;
use Illuminate\Support\Facades\Crypt;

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

        $outletPin = Outlet::whereId($this->outletId)->first()->outlet_pin;
        // dd(Crypt::decrypt($outletPin));
        return true;
        if (Crypt::decrypt($outletPin) == $value) {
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
