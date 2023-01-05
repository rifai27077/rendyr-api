<?php

namespace Database\Seeders;

use App\Models\Mode;
use Illuminate\Database\Seeder;

class ModeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Mode::truncate();        
        $arr = [
            ['name' => 'Umum', 'image' => 'kasair/image/resources/generic.png'],
            ['name' => 'Resto/Kafe', 'image' => 'kasair/image/resources/cafe-resto.png'],
            ['name' => 'Retail', 'image' => 'kasair/image/resources/retail.png'],
            ['name' => 'Laundry', 'image' => 'kasair/image/resources/laundry.png'],
            ['name' => 'Cucian Mobil', 'image' => 'kasair/image/resources/carwash.png'],
            ['name' => 'Barbershop', 'image' => 'kasair/image/resources/barbershop.png'],
            ['name' => 'Bengkel', 'image' => 'kasair/image/resources/car-workshop.png'],
            ['name' => 'Rental', 'image' => 'kasair/image/resources/generic.png'],
            ['name' => 'Penginapan', 'image' => 'kasair/image/resources/hotel-resort.png'],
        ];
        foreach ($arr as $value) {
            $db = new Mode;
            $db->name = $value['name'];
            $db->image = $value['image'];
            $db->save();
        }
    }
    
}
