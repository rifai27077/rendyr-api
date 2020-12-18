<?php

namespace Database\Seeders;

use App\Models\Payroll;
use Illuminate\Database\Seeder;

class PayrollSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Truncate Table
        Payroll::truncate();

        // Seed Table
        $db = new Payroll;
        $db->outlet_id = 2;
        $db->user_id = 4;
        $db->amount = 2000000;
        $db->payroll_date = date('Y-m-d');
        $db->period = date('Y-m-d');
        $db->save();

        $db = new Payroll;
        $db->outlet_id = 2;
        $db->user_id = 4;
        $db->amount = 2000000;
        $db->payroll_date = date('Y-m-d');
        $db->period = date('Y-m-d');
        $db->save();

        $db = new Payroll;
        $db->outlet_id = 2;
        $db->user_id = 5;
        $db->amount = 2000000;
        $db->payroll_date = date('Y-m-d');
        $db->period = date('Y-m-d');
        $db->save();

        $db = new Payroll;
        $db->outlet_id = 2;
        $db->user_id = 6;
        $db->amount = 2000000;
        $db->payroll_date = date('Y-m-d');
        $db->period = date('Y-m-d');
        $db->save();

    }
}
