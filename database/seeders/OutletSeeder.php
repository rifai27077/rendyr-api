<?php

namespace Database\Seeders;

use App\Models\Outlet;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Outlet::truncate();

        $websiteImage = [];
        $a = 1;
        while ($a <= 8) {
            array_push($websiteImage, 'kasair/image/outlet-website/default-slider.svg');
            $a++;
        }

        $featureSetting = [];
        $a = 1;
        while ($a <= 8) {
            array_push($featureSetting, 1);
            $a++;
        }

        // Seed Table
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
        $data->enable_tax = 1;
        $data->feature_preset = 1;
        $data->address = 'Pasar Lama, Tangerang';
        $data->description = 'Outlet Ahong Cabang Pasar Lama, Tangerang';
        $data->marque = $data->name;
        $data->website_image = json_encode($websiteImage);
        $data->feature_setting = json_encode($featureSetting);
        $data->save();

        $data = new Outlet;
        $data->company_id = 3;
        $data->struct_id = 1;
        $data->name = 'Toko Afuk Tangerang';
        $data->phone = '9828292729';
        $data->code = '00002';
        $data->tax_name = 'Pajak Belanja';
        $data->tax_amount = 10;
        $data->enable_tax = 1;
        $data->address = 'Pasar Lama, Tangerang';
        $data->description = 'Outlet Afuk Cabang Pasar Baru, Tangerang';
        $data->marque = $data->name;
        $data->website_image = json_encode($websiteImage);
        $data->feature_setting = json_encode($featureSetting);
        $data->save();
    }
}
