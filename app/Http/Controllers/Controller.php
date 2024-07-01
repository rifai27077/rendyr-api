<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;

class Controller extends BaseController
{
    // Validation
    public function welcome()
    {
        return '<div style="font-weight:bold; text-align: center;">Kasair API</div>';
    }
}
