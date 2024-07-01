<?php

namespace Database\Seeders;

use App\Helpers\Constant;
use Illuminate\Support\Str;
use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Company::truncate();

        // Seed Table
        $db = new Company;
        $db->name = 'Vendor Kasair';
        $db->description = 'Vendor Kasair';
        $db->save();

        $db = new Company;
        $db->name = 'CV Bangun Ahong Sejahtera';
        $db->address = 'Tanah Abang, Jakarta';
        $db->description = 'Company Pak Ahong';
        $db->owner_referal_code = Str::random(Constant::$COMPANY_REFERAL_LENGTH);
        $db->save();

    }
}
