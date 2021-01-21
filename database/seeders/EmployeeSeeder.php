<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Truncate Table
        Employee::truncate();

        // Seed Table
        $db = new Employee;
        $db->user_id = 3;
        $db->salary = 2000000;
        $db->npwp = Str::random(6);
        $db->save();
        
        $db = new Employee;
        $db->user_id = 4;
        $db->salary = 2000000;
        $db->npwp = Str::random(6);
        $db->save();

        $db = new Employee;
        $db->user_id = 5;
        $db->salary = 2000000;
        $db->npwp = Str::random(6);
        $db->save();

        $db = new Employee;
        $db->user_id = 6;
        $db->salary = 2000000;
        $db->npwp = Str::random(6);
        $db->save();

        $db = new Employee;
        $db->user_id = 7;
        $db->salary = 1000000;
        $db->npwp = Str::random(6);
        $db->save();

        $db = new Employee;
        $db->user_id = 8;
        $db->salary = 1500000;
        $db->npwp = Str::random(6);
        $db->save();

    }
}
