<?php

namespace App\Helpers;

class Util {

    // remove empty new line from string
    public static function cleanText($text) :string
    {
        return str_replace(array("\r", "\n"), '', $text);
    }

    // check is JSON valid
    public static function checkJSON($string)
    {
        return is_string($string) && is_array(json_decode($string, true)) ? true : false;
    }

}
