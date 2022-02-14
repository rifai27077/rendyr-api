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
        $data->outlet_id = 0;
        $data->name = 'Cash';
        $data->is_e_wallet = '0';
        $data->description = 'Bayar Tunai';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'Transfer';
        $data->is_e_wallet = '3';
        $data->description = 'Transfer';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'EDC';
        $data->is_e_wallet = '0';
        $data->description = 'Bayar EDC';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'E-Wallet';
        $data->is_e_wallet = '0';
        $data->description = 'Bayar E-Wallet';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'Lainnya';
        $data->is_e_wallet = '0';
        $data->description = 'Lain-lain';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'Gopay';
        $data->is_e_wallet = '1';
        $data->image = 'kasair/image/payment-method-logo/gopay.png';
        $data->description = 'Bayar dengan gopay';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'Ovo';
        $data->is_e_wallet = '1';
        $data->image = 'kasair/image/payment-method-logo/ovo.png';
        $data->description = 'Bayar dengan Ovo';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'Dana';
        $data->is_e_wallet = '1';
        $data->image = 'kasair/image/payment-method-logo/dana.png';
        $data->description = 'Bayar dengan Dana';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'BCA Barcode';
        $data->is_e_wallet = '2';
        $data->image = 'kasair/image/payment-method-logo/bank-bca.png';
        $data->description = 'BCA Barcode';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'Shopee Pay';
        $data->is_e_wallet = '1';
        $data->image = 'kasair/image/payment-method-logo/shopeepay.png';
        $data->description = 'Bayar dengan Shopee Pay';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'QRIS';
        $data->is_e_wallet = '1';
        $data->image = 'kasair/image/payment-method-logo/qris.png';
        $data->description = 'Bayar dengan QRIS';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'GrabFood';
        $data->image = 'kasair/image/payment-method-logo/grab-food.png';
        $data->is_e_wallet = '2';
        $data->description = 'GrabFood';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'GoFood';
        $data->image = 'kasair/image/payment-method-logo/go-food.png';
        $data->is_e_wallet = '2';
        $data->description = 'GoFood';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'Shopee Food';
        $data->image = 'kasair/image/ojek-online-logo/shopee-food-logo.png';
        $data->is_e_wallet = '2';
        $data->description = 'Shopee Food';
        $data->save();

        $data = new PaymentMethod;
        $data->outlet_id = 0;
        $data->name = 'Traveloka Eats';
        $data->image = 'kasair/image/ojek-online-logo/traveloka-eats.png';
        $data->is_e_wallet = '2';
        $data->description = 'Traveloka Eats';
        $data->save();

    }
}
