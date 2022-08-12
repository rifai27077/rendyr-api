<?php

namespace App\Helpers;

class Util {

    // remove empty new line from string
    public static function cleanText($text) :string
    {
        return str_replace(array("\r", "\n"), '', $text);
    }

}
