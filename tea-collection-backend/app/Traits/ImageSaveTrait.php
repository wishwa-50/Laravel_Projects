<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait ImageSaveTrait
{
    public function save_image($request_image, $folder_name, $oldImagePath)
    {
        try {
            // If there is an old image path, delete the old image
            if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }

            // Extract base64 image data
            $base64File = $request_image;

            // Decode the base64 image data
            $decodedFile = base64_decode($base64File);
            if ($decodedFile === false) {
                return null;
            }

            // Create an image resource from the decoded data
            $image = imagecreatefromstring($decodedFile);
            if ($image === false) {
                return null;
            }

            // Get the original image dimensions
            $width = imagesx($image);
            $height = imagesy($image);

            // Resize the image to a max width of 1024px while maintaining aspect ratio
            $maxWidth = 1024;
            $newWidth = min($maxWidth, $width);
            $newHeight = ($newWidth / $width) * $height;
            $newImage = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            // Generate a unique filename
            $filename = uniqid().'.jpg';  // Unique file name
            $relativePath = $folder_name.'/'.$filename;

            // Ensure the folder exists, create it if not
            if (! Storage::disk('public')->exists($folder_name)) {
                Storage::disk('public')->makeDirectory($folder_name);
            }

            // Save the image to the disk (public storage)
            $savedImagePath = storage_path('app/public/'.$relativePath);
            imagejpeg($newImage, $savedImagePath, 100);

            // Clean up and destroy image resources
            imagedestroy($image);
            imagedestroy($newImage);

            // Return the relative path of the saved image
            return $relativePath;
        } catch (\Throwable $th) {
            return null;
        }
    }
}
