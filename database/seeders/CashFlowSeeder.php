<?php

namespace Database\Seeders;

use App\Models\CashFlow;
use Illuminate\Database\Seeder;

class CashFlowSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        CashFlow::truncate();

        // Seed Table
        CashFlow::factory()
            ->count(3)
            ->create();
            
    }
}
