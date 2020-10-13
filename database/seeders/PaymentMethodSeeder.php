<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        PaymentMethod::truncate();

        // Seed Table
        $data = new PaymentMethod;
        $data->outlet_id = 1;
        $data->name = 'Cash';
        $data->description = 'Bayar Tunai';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 1;
        $data->name = 'Gopay';
        $data->description = 'Bayar dengan gopay';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 1;
        $data->name = 'Ovo';
        $data->description = 'Bayar dengan Ovo';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 1;
        $data->name = 'Dana';
        $data->description = 'Bayar dengan Dana';
        $data->save();
            
    }
}
