<?php

namespace App\Helpers;

class AbsenceHelper {
 
    public static function uploadImage($imageName, $compressedImg)
    {
        try {
            // upload image s3
            return StorageHelper::store("/images/absence/", $imageName, $compressedImg, true);
        } catch (\Exception $e) {
            return response()->json([
                'title' => 'warning',
                'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                'exception' => $e->getMessage()
            ], 422);
        }
    }

}