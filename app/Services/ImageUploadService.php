<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function delete(?string $path, string $disk = 'public'): void
    {
        if ($path !== null && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    public function store(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $extension = $file->extension();
        $path = trim($directory, '/').'/'.Str::uuid().'.'.$extension;

        if (! function_exists('imagecreatefromstring')) {
            Storage::disk($disk)->putFileAs($directory, $file, basename($path));

            return $path;
        }

        $imageData = file_get_contents($file->getRealPath());

        if ($imageData === false) {
            Storage::disk($disk)->putFileAs($directory, $file, basename($path));

            return $path;
        }

        $sourceImage = imagecreatefromstring($imageData);

        if ($sourceImage === false) {
            Storage::disk($disk)->putFileAs($directory, $file, basename($path));

            return $path;
        }

        $sourceWidth = imagesx($sourceImage);
        $sourceHeight = imagesy($sourceImage);
        $targetWidth = min($sourceWidth, 1600);
        $targetHeight = (int) round(($sourceHeight / max($sourceWidth, 1)) * $targetWidth);
        $targetImage = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($extension === 'png') {
            imagealphablending($targetImage, false);
            imagesavealpha($targetImage, true);
            $transparent = imagecolorallocatealpha($targetImage, 255, 255, 255, 127);
            imagefilledrectangle($targetImage, 0, 0, $targetWidth, $targetHeight, $transparent);
        }

        imagecopyresampled(
            $targetImage,
            $sourceImage,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $sourceWidth,
            $sourceHeight,
        );

        ob_start();

        if ($extension === 'png') {
            imagepng($targetImage, null, 8);
        } else {
            imagejpeg($targetImage, null, 82);
        }

        $binary = ob_get_clean();

        imagedestroy($sourceImage);
        imagedestroy($targetImage);

        if ($binary === false) {
            Storage::disk($disk)->putFileAs($directory, $file, basename($path));

            return $path;
        }

        Storage::disk($disk)->put($path, $binary);

        return $path;
    }
}
