<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class StorageHelper
{

    public static function store($dir, $imageName, $imageFile)
    {
        $dt = Carbon::now();
        $year = Carbon::parse($dt)->format('Y');
        $month = Carbon::parse($dt)->format('m');
        $filePath = "kasair/" . $year . "/" . $month . $dir . $imageName;
        Storage::disk('s3')->put($filePath, file_get_contents($imageFile));
        return $filePath;
    }

}
