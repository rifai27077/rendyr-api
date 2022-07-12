<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShortcutMenuController extends Controller
{

    public function fetch()
    {
        // structures
        [
            'data' => ['all menus here'],
            'menu_dir' => [
                '/customer/' => '1'
            ]
        ];
    }

}
