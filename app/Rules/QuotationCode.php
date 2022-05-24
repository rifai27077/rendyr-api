<?php

namespace App\Rules;

use App\Models\Quotation;
use Illuminate\Contracts\Validation\Rule;

class QuotationCode implements Rule
{

    private $outletId;

    public function __construct($outletId)
    {
        $this->outletId = $outletId;
    }

    public function passes($attribute, $value)
    {
        $find = Quotation::where([
            ['outlet_id', $this->outletId],
            ['code', $value]
        ]);
        if ($find->count() != 0) {
            return false;
        } else {
            return true;
        }
    }

    public function message()
    {
        return 'Kode quotation ini sudah dipakai quotation lain';
    }

}
