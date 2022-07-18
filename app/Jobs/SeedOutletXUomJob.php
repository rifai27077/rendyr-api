<?php

namespace App\Jobs;

use App\Helpers\OutletXUomHelper;

class SeedOutletXUomJob extends Job
{

    private $outletId = 0;

    public function __construct($outletId)
    {
        $this->outletId = $outletId;
    }

    public function handle()
    {
        // seed
        OutletXUomHelper::insertPredefinedData($this->outletId);
    }

}
