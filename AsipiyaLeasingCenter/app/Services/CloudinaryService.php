<?php

namespace App\Services;

use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    /**
     * Upload an image to Cloudinary.
     *
     * @param mixed $filePath The file or path to upload
     * @param string $folderPath The folder name in Cloudinary (default: asipiya-account-center)
     * @return string The secure URL of the uploaded image
     * @throws \Exception
     */
    public const DEFAULT_FOLDER = 'asipiya-account-center';

    public function uploadImage($filePath, $folderPath = self::DEFAULT_FOLDER)
    {
        try {
            $options = [];
            if ($folderPath) {
                $options['folder'] = $folderPath;
            }

            // Using the Cloudinary Laravel package wrapper
            $result = Cloudinary::upload($filePath instanceof \Illuminate\Http\UploadedFile ? $filePath->getRealPath() : $filePath, $options);

            return $result->getSecurePath();
        } catch (\Exception $e) {
            Log::error("Error uploading image to Cloudinary: " . $e->getMessage());
            throw new \Exception("Image upload failed");
        }
    }

    /**
     * Delete an image from Cloudinary.
     *
     * @param string $publicId The public ID of the image
     * @return mixed
     * @throws \Exception
     */
    public function deleteImage($publicId)
    {
        try {
            // Usually destroy is called via uploader() or direct API
            // The package often exposes destroy via uploadApi() or similar
            // Assuming simplified usage:
            return Cloudinary::destroy($publicId);
        } catch (\Exception $e) {
            Log::error("Error deleting image from Cloudinary: " . $e->getMessage());
            throw new \Exception("Image deletion failed");
        }
    }
}
