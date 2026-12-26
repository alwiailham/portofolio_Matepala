<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUploadService
{
    /**
     * Upload and resize image
     *
     * @param UploadedFile $file
     * @param string $folder
     * @param int|null $width
     * @param int|null $height
     * @return string
     */
    public function upload(UploadedFile $file, string $folder, ?int $width = null, ?int $height = null): string
    {
        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
        $path = $folder . '/' . $filename;

        // Process image with Intervention (v4.0.4)
        $image = Image::decode($file);

        // Resize if width or height is provided
        if ($width || $height) {
            $image->scale(width: $width, height: $height);
        }

        // Save to public disk
        Storage::disk('public')->put($path, $image->encodeUsingFileExtension('jpg')->toString());

        return $path;
    }

    /**
     * Delete image from storage
     *
     * @param string|null $path
     * @return bool
     */
    public function delete(?string $path): bool
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }
}
