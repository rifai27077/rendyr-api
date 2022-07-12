<?php

namespace Database\Seeders;

use App\Models\FeaturePreset;
use Illuminate\Database\Seeder;

class FeaturePresetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate
        FeaturePreset::truncate();

        // seed
        $db = new FeaturePreset();
        $db->name = "Kedai Kopi / Restoran / Toko Makanan-Minuman, dll";
        $db->content = $this->generateContent();
        $db->save();

        $db = new FeaturePreset();
        $db->name = "Retail";
        $excepts = [4, 9];
        $db->content = $this->generateContent($excepts);
        $db->save();

        $db = new FeaturePreset();
        $db->name = "Laundry";
        $excepts = [4, 7, 9];
        $db->content = $this->generateContent($excepts);
        $db->save();

        $db = new FeaturePreset();
        $db->name = "Cucian Mobil";
        $excepts = [4, 5, 7, 9];
        $db->content = $this->generateContent($excepts);
        $db->save();

        $db = new FeaturePreset();
        $db->name = "Barbershop / Salon";
        $excepts = [4, 5, 7, 9];
        $db->content = $this->generateContent($excepts);
        $db->save();
    }

    private function generateContent($excepts = null)
    {
        $arr = [];
        $a = 1;
        while ($a <= 12) {
            if ($excepts) {
                if (!in_array($a, $excepts))
                    array_push($arr, [
                        'menu_group_id' => $a
                    ]);
            } else {
                array_push($arr, [
                    'menu_group_id' => $a
                ]);
            }
            $a++;
        }
        return json_encode($arr);
    }

}
