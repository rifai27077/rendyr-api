<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Uom;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class UomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Uom::truncate();
        $json = File::get('database/data/uom.json');
        $data = json_decode($json);
        foreach ($data as $obj) {
            $timestamp = Carbon::now();
            Uom::create(array(
                'id' => $obj->id,
                'name' => $obj->name,
                'description' => $obj->description,
                'created_at' => $timestamp,
                'updated_at' => $timestamp
            ));
        }
    }
}
