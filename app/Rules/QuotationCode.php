<?php

namespace App\Rules;

use App\Models\Quotation;
use Illuminate\Contracts\Validation\Rule;

class QuotationCode implements Rule
{

    private $outletId;
    private $id = 0;

    public function __construct($outletId, $id = 0)
    {
        $this->outletId = $outletId;
        $this->id = $id;
    }

    public function passes($attribute, $value)
    {
        $whereArr = [
            ['outlet_id', $this->outletId],
            ['code', $value]
        ];
        if ($this->id != 0)
            array_push($whereArr, ['id', '!=', $this->id]);
        $find = Quotation::where($whereArr);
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
