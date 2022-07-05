<?php

namespace App\Jobs;

use Database\Seeders\MenuXRoleAdvanceSeeder;
use Database\Seeders\MenuXRoleSeeder;
use Illuminate\Support\Facades\Artisan;

class SeedMenuXRoleJob extends Job
{

    public function __construct()
    {
    }

    public function handle()
    {
        Artisan::call('db:seed', ['--class' => MenuXRoleSeeder::class]);
        Artisan::call('db:seed', ['--class' => MenuXRoleAdvanceSeeder::class]);
    }

}
