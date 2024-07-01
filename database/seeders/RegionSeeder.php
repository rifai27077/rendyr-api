<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $json = File::get("database/data/regions.json");
        $data = json_decode($json);
        foreach ($data as $obj) {
            Region::create(array(
                'id' => $obj->id,
                'code' => $obj->code,
                'name' => $obj->name,
                'parent_id' => $obj->parent_id
            ));
        }
    }
}
