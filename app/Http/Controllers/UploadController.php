<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|image|max:10240', // max 10MB
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension() ?: 'png';
            $filename = time() . '-' . Str::random(10) . '.' . $extension;

            // Make sure the destination directory exists
            $destinationPath = public_path('uploads');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $filename);
            
            // Return public URL relative or absolute.
            // Since frontend and backend run on different ports, absolute URL is best.
            $publicUrl = url('uploads/' . $filename);

            return response()->json([
                'success' => true,
                'publicUrl' => $publicUrl,
                'filePath' => 'uploads/' . $filename
            ]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
