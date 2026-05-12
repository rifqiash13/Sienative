<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageHelper
{
    /**
     * Upload and compress image using GD
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @param int $quality (0-100)
     * @return string|false Path to saved file
     */
    public static function uploadAndCompress($file, $folder, $quality = 70)
    {
        if (!$file || !$file->isValid()) {
            return false;
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = time() . '_' . Str::random(10) . '.' . $extension;
        $path = $folder . '/' . $filename;
        
        $tempPath = $file->getRealPath();
        
        // Create image from source
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $image = imagecreatefromjpeg($tempPath);
                break;
            case 'png':
                $image = imagecreatefrompng($tempPath);
                // Maintain transparency for PNG
                imagealphablending($image, false);
                imagesavealpha($image, true);
                break;
            case 'webp':
                $image = imagecreatefromwebp($tempPath);
                break;
            default:
                // For other types, just store normally
                return $file->store($folder, 'public');
        }

        if (!$image) {
            return $file->store($folder, 'public');
        }

        // Start buffering to capture output
        ob_start();
        
        // Save/compress based on type
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                imagejpeg($image, null, $quality);
                break;
            case 'png':
                // PNG compression is 0-9 (0 = no compression, 9 = max)
                // We map 0-100 quality to 0-9 compression (inverted)
                $pngQuality = 9 - round(($quality / 100) * 9);
                imagepng($image, null, $pngQuality);
                break;
            case 'webp':
                imagewebp($image, null, $quality);
                break;
        }
        
        $compressedData = ob_get_clean();
        imagedestroy($image);

        // Save to public disk
        $success = Storage::disk('public')->put($path, $compressedData);

        return $success ? $path : false;
    }
}
