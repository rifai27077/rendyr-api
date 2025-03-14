<?php

namespace Database\Seeders;

use App\Helpers\EmailActivationHelper;
use App\Models\Outlet;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{

    public function run()
    {
        // truncate
        Outlet::truncate();

        // seed
        $data = new Outlet;
        $data->company_id = 1;
        $data->name = 'Vendor Kasair';
        $data->code = '00000';
        $data->description = 'Vendor Kasair';
        $data->save();

        $data = new Outlet;
        $data->company_id = 2;
        $data->struct_id = 1;
        $data->name = 'Toko Ahong Cabang Tangerang';
        $data->phone = '9828292729';
        $data->code = '00001';
        $data->tax_name = 'Pajak Belanja';
        $data->tax_amount = 10;
        $data->active_period = 365;
        $data->enable_tax = 1;
        $data->feature_preset = 1;
        $data->address = 'Pasar Lama, Tangerang';
        $data->description = 'Outlet Ahong Cabang Pasar Lama, Tangerang';
        $data->marque = $data->name;
        $data->end_date = Carbon::now()->addYear();
        $data->website_image = EmailActivationHelper::setWebsiteImages();
        $data->feature_setting = EmailActivationHelper::setfeatureSettings();
        $data->save();
    }

}
