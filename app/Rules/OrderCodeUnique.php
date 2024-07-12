<?php

namespace App\Rules;

use App\Models\Order;
use Illuminate\Contracts\Validation\Rule;

class OrderCodeUnique implements Rule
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
        $order = Order::select('id')->where([
            ['outlet_id', $this->outlet_id],
            ['code', $value]
        ])->first();        
        return !$order;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Nomor Sales Order Sudah Dipakai';
    }
}
