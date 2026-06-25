<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait ImageUpload
{
    function save_image($request_image, $folder_name, $oldImagePath)
    {
        try {

            if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }

            if ($request_image) {
                $folderPath = storage_path('app/public/' . $folder_name);
                if (!is_dir($folderPath)) {
                    mkdir($folderPath, 0755, true);
                }

                $tempPath = $request_image->getPathname();
                $image = imagecreatefromstring(file_get_contents($tempPath));
                $width = imagesx($image);
                $height = imagesy($image);
                $maxWidth = 1024;
                $newWidth = min($maxWidth, $width);
                $newHeight = ($newWidth / $width) * $height;
                $newImage = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                $filename = uniqid() . '.jpg';
                $relativePath = $folder_name . '/' . $filename;
                imagejpeg($newImage, storage_path('app/public/' . $relativePath), 100);
                imagedestroy($image);
                imagedestroy($newImage);
                return $relativePath;
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => "Something went wrong...! Contact your admin...", 'status' => false], 500);
        }
    }
}
