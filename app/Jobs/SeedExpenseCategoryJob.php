<?php

namespace App\Jobs;

use App\Helpers\ExpenseCategoryHelper;

class SeedExpenseCategoryJob extends Job
{

    private $outletId = 0;

    public function __construct($outletId)
    {
        $this->outletId = $outletId;
    }

    public function handle()
    {
        // seed
        ExpenseCategoryHelper::insertPredefinedData($this->outletId);
    }

}
