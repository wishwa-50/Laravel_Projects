<?php

namespace App\Traits;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

trait SaveImageTrait
{
    /**
     * Save base64 encoded image to local storage
     *
     * @param string $base64Image
     * @param string $folder
     * @return string|null
     */
    public function saveBase64Image(string $base64Image, string $folder = 'images'): ?string
    {
        try {
            //match req anja
            if (!preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                dd("error anja");
                return null;
            }

            $imageType = strtolower($type[1]); // jpg, png, gif etc.
            $imageData = substr($base64Image, strpos($base64Image, ',') + 1);
            $imageData = base64_decode($imageData);

            if ($imageData === false) {
                dd("here aaaaaaaaaaaaaaaaaaaaaaa");
                return null;
            }

            //file name
            $fileName = Str::uuid() . '.' . $imageType;

            // Path relative to storage/app/public
            $filePath = $folder . '/' . $fileName;

            // Store file
            Storage::disk('public')->put($filePath, $imageData);


            return asset('storage/' . $filePath);

        } catch (\Exception $e) {
            return null;
        }
    }
}
