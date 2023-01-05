<?php

namespace Database\Seeders;

use App\Models\MenuGroup;
use App\Models\ModeXMenuGroup;
use Illuminate\Database\Seeder;

class ModeXMenuGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ModeXMenuGroup::truncate();

        $modeNoSelfService = [3, 4, 5];
        $modeNoSelfServiceRecipeSplitPrint = [6, 8, 9];
        $groupNoSelfService = MenuGroup::select('id')->where('id', '!=', 9)->get();
        $groupNoSelfServiceRecipeSplitPrint = MenuGroup::select('id')->whereNotIn('id', [4, 7, 9])->get();
        $groupBengkel = MenuGroup::select('id')->whereNotIn('id', [4, 9])->get();

        // seed retail, laundry, cucian mobil mode
        foreach ($modeNoSelfService as $mode1) {
            foreach ($groupNoSelfService as $value1) {
                $db = new ModeXMenuGroup;
                $db->mode_id = $mode1;
                $db->menu_group_id = $value1->id;
                $db->save();
            }
        }

        // seed barbershop, rental, penginapan mode
        foreach ($modeNoSelfServiceRecipeSplitPrint as $mode2) {
            foreach ($groupNoSelfServiceRecipeSplitPrint as $value2) {
                $db = new ModeXMenuGroup;
                $db->mode_id = $mode2;
                $db->menu_group_id = $value2->id;
                $db->save();
            }
        }

        // seed bengkel mode         
        foreach ($groupBengkel as $value3) {
            $db = new ModeXMenuGroup;
            $db->mode_id = 7;
            $db->menu_group_id = $value3->id;
            $db->save();
        }
    }
}
