<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageHelper
{
    /**
     * Upload and compress image using GD with a maximum size limit
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @param int $maxSize (in bytes, default 2MB)
     * @param int $initialQuality (0-100)
     * @return string|false Path to saved file
     */
    public static function uploadAndCompress($file, $folder, $maxSize = 2097152, $initialQuality = 80)
    {
        if (!$file || !$file->isValid()) {
            return false;
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = time() . '_' . Str::random(10) . '.' . $extension;
        
        // Ensure folder doesn't start with /
        $folder = trim($folder, '/');
        $path = $folder . '/' . $filename;
        
        $tempPath = $file->getRealPath();
        
        // Create image from source
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $image = @imagecreatefromjpeg($tempPath);
                break;
            case 'png':
                $image = @imagecreatefrompng($tempPath);
                if ($image) {
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                }
                break;
            case 'webp':
                $image = @imagecreatefromwebp($tempPath);
                break;
            default:
                // For other types, just store normally if it's under max size
                if ($file->getSize() <= $maxSize) {
                    return $file->store($folder, 'public');
                }
                return false; // Or handle other types if needed
        }

        if (!$image) {
            // Fallback to normal store if GD fails
            return $file->store($folder, 'public');
        }

        $quality = $initialQuality;
        $compressedData = '';
        
        // Iteratively compress until size is under limit or quality is too low
        do {
            ob_start();
            switch ($extension) {
                case 'jpeg':
                case 'jpg':
                    imagejpeg($image, null, $quality);
                    break;
                case 'png':
                    $pngQuality = 9 - round(($quality / 100) * 9);
                    imagepng($image, null, $pngQuality);
                    break;
                case 'webp':
                    imagewebp($image, null, $quality);
                    break;
            }
            $compressedData = ob_get_clean();
            
            // If size is still too big, reduce quality
            if (strlen($compressedData) > $maxSize) {
                $quality -= 10;
            } else {
                break;
            }
        } while ($quality >= 30); // Don't go below 30% quality

        imagedestroy($image);

        // Save to public disk
        $success = Storage::disk('public')->put($path, $compressedData);

        return $success ? $path : false;
    }
    /**
     * Get clean URL for the image
     * 
     * @param string|null $path
     * @return string
     */
    public static function getImageUrl($path)
    {
        if (!$path) return '';

        // If it's already a full URL or data URI
        if (Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }

        // If it starts with uploads/ (legacy)
        if (Str::startsWith($path, 'uploads/')) {
            return asset($path);
        }

        // If it already starts with storage/
        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        // Default to storage disk
        return asset('storage/' . ltrim($path, '/'));
    }
}
