<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Customer;

class EmailUnique implements Rule
{

    private $outlet_id;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($outlet_id)
    {
      $this->outlet_id = $outlet_id;    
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
        $customer = Customer::where([
            ['outlet_id', $this->outlet_id],
            ['email', $value]
        ]);
        if ($customer->count() == 0) {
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
        return 'Email Sudah Terdaftar';
    }
}
