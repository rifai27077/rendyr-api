<?php

namespace App\Jobs;

use App\Models\MenuXRole;
use App\Models\OutletMenuAccess;

class SeedOutletMenuAccessJob extends Job
{

    private $outletId = 0;

    public function __construct($outletId)
    {
        $this->outletId = $outletId;
    }

    public function handle()
    {
        // seed
        $mainArr = [];
        $arr = [];
        if ($this->outletId != 1) {
            $predefined = MenuXRole::whereNotIn('role_id', [4, 7])->get();
        } else {
            $predefined = MenuXRole::whereIn('role_id', [4, 7])->get();
        }
        foreach ($predefined as $value) {
            array_push($arr, [
                'menu_id' => $value->menu_id,
                'role_id' => $value->role_id,
                'is_default' => $value->is_default
            ]);
        }
        array_push($mainArr, [
            'outlet_id' => $this->outletId,
            'access' => json_encode($arr)
        ]);
        OutletMenuAccess::insert($mainArr);
    }

}
