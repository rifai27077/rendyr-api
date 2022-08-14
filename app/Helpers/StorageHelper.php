<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class StorageHelper
{

    public static function store($dir, $imageName, $imageFile, $compressed = false)
    {
        $dt = Carbon::now();
        $year = Carbon::parse($dt)->format('Y');
        $month = Carbon::parse($dt)->format('m');
        $filePath = "kasair/" . $year . "/" . $month . $dir . $imageName;
        if ($compressed) $finalFile = $imageFile;
        else $finalFile = file_get_contents($imageFile);
        Storage::disk('s3')->put($filePath, $finalFile);
        return $filePath;
    }

}
