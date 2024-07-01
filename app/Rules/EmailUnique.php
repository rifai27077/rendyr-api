<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Customer;
use App\Models\MarketingPartner;
use Illuminate\Database\Eloquent\Model;

class EmailUnique implements Rule
{

    private $outlet_id;
    private Model $obj;

    public function __construct($outlet_id, Model $obj)
    {
        $this->outlet_id = $outlet_id;
        $this->obj = $obj;
    }

    public function passes($attribute, $value)
    {
        switch (true) {

                // if customer
            case $this->obj instanceof Customer:
                $customer = Customer::where([
                    ['outlet_id', $this->outlet_id],
                    ['email', $value]
                ]);
                if ($customer->count() == 0) {
                    return true;
                } else {
                    return false;
                }
                break;

                // if marketing partner
            case $this->obj instanceof MarketingPartner:
                $marketingPartner = MarketingPartner::where([
                    ['outlet_id', $this->outlet_id],
                    ['email', $value]
                ]);
                if ($marketingPartner->count() == 0) {
                    return true;
                } else {
                    return false;
                }
                break;

            default:
                return true;
                break;
        }
    }


    public function message()
    {
        return 'Email Sudah Terdaftar';
    }
}
