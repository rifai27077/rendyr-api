<?php

namespace Database\Seeders;

use App\Models\XenditPaymentMethod;
use Illuminate\Database\Seeder;

class XenditPaymentMethodSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        XenditPaymentMethod::truncate();

        // Seed Table

        // bank
        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'BCA';
        $db->url_image = 'kasair/image/payment-method-logo/bank-bca.png';
        $db->code = 'BCA';
        $db->category = 1;

        $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'BRI';
        $db->url_image = 'kasair/image/payment-method-logo/bank-bri.png';
        $db->code = 'BRI';
        $db->category = 1;

        $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'BNI';
        $db->url_image = 'kasair/image/payment-method-logo/bank-bni.png';
        $db->code = 'BNI';
        $db->category = 1;

        $db->save();

        // $db = new XenditPaymentMethod;
        // $db->payment_method_name = 'BSI';
        // $db->url_image = 'kasair/image/payment-method-logo/bank-bsi.png';
        // $db->code = 'BSI';
        // $db->category = 1;

        // $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'Mandiri';
        $db->url_image = 'kasair/image/payment-method-logo/bank-mandiri.png';
        $db->code = 'MANDIRI';
        $db->category = 1;

        $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'Permata Bank';
        $db->url_image = 'kasair/image/payment-method-logo/permata-bank.png';
        $db->code = 'PERMATA';
        $db->category = 1;

        $db->save();

        // retail

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'Alfamart';
        $db->url_image = 'kasair/image/payment-method-logo/alfamart.png';
        $db->code = 'ALFAMART';
        $db->category = 2;

        $db->save();

        // E-wallet

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'DANA';
        $db->url_image = 'kasair/image/payment-method-logo/dana.png';
        $db->code = 'DANA';
        $db->category = 3;
        $db->order = 5;
        $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'GOPAY';
        $db->url_image = 'kasair/image/payment-method-logo/gopay.png';
        $db->code = 'GOPAY';
        $db->category = 3;
        $db->order = 3;
        $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'LinkAja';
        $db->url_image = 'kasair/image/payment-method-logo/linkaja.png';
        $db->code = 'LINKAJA';
        $db->category = 3;
        $db->order = 6;
        $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'OVO';
        $db->url_image = 'kasair/image/payment-method-logo/ovo.png';
        $db->code = 'OVO';
        $db->category = 3;
        $db->order = 2;
        $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'ShopeePay';
        $db->url_image = 'kasair/image/payment-method-logo/shopeepay.png';
        $db->code = 'SHOPEEPAY';
        $db->category = 3;
        $db->order = 4;
        $db->save();

        $db = new XenditPaymentMethod;
        $db->payment_method_name = 'QRIS';
        $db->url_image = 'kasair/image/payment-method-logo/qris.png';
        $db->code = 'QRIS';
        $db->category = 3;
        $db->order = 1;
        $db->save();
    }
}
