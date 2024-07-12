<?php

namespace App\Rules;

use App\Models\Invoice;
use Illuminate\Contracts\Validation\Rule;

class InvoiceNumberUnique implements Rule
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
        $invoice = Invoice::select('id')->where([
            ['outlet_id', $this->outlet_id],
            ['invoice_number', $value]
        ])->first();        
        return !$invoice;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Nomor Invoice Sudah Dipakai.';
    }
}
