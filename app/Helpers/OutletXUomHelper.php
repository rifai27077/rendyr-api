<?php

namespace App\Helpers;

use App\Models\OutletXUom;
use App\Models\Uom;

class OutletXUomHelper
{

    // insert predefined outlet_x_uom for new outlet
    public static function insertPredefinedData($outletId)
    {
        $uoms = Uom::select('id')->get();
        $arr = [];
        foreach ($uoms as $uom) {
            array_push($arr, [
                'outlet_id' => $outletId,
                'uom_id' => $uom->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        OutletXUom::insert($arr);
    }

}
