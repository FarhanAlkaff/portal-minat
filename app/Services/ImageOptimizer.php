<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizer
{
    /**
     * Convert and store an uploaded image file into WebP format on specified disk.
     *
     * @param UploadedFile $file
     * @param string $directory (default: 'students/photos')
     * @param string $disk (default: 'public')
     * @param int $quality (1-100, default: 82)
     * @param int|null $maxWidth (default: 1200)
     * @return string Relative path of stored webp file
     */
    public static function storeAsWebp(
        UploadedFile $file,
        string $directory = 'students/photos',
        string $disk = 'public',
        int $quality = 82,
        ?int $maxWidth = 1200
    ): string {
        $realPath = $file->getRealPath();
        if (!$realPath || !file_exists($realPath)) {
            return $file->store($directory, $disk);
        }

        $image = self::createImageResource($realPath, $file->getMimeType());

        // If GD fails or imagewebp is unavailable, fallback to regular store
        if (!$image || !function_exists('imagewebp')) {
            return $file->store($directory, $disk);
        }

        // Auto-orient based on EXIF (if available)
        $image = self::autoRotateByExif($image, $realPath, $file->getMimeType());

        // Optional resizing if width exceeds $maxWidth
        $image = self::resizeIfNeeded($image, $maxWidth);

        // Render to WebP buffer
        ob_start();
        imagewebp($image, null, $quality);
        $webpData = ob_get_clean();
        imagedestroy($image);

        if ($webpData === false || strlen($webpData) === 0) {
            return $file->store($directory, $disk);
        }

        // Generate clean webp filename and save to storage
        $filename = Str::random(40) . '.webp';
        $fullPath = rtrim($directory, '/') . '/' . $filename;

        Storage::disk($disk)->put($fullPath, $webpData);

        return $fullPath;
    }

    /**
     * Convert an existing file on disk directly to a WebP file.
     *
     * @param string $sourcePath
     * @param string $destinationPath
     * @param int $quality
     * @param int|null $maxWidth
     * @return bool
     */
    public static function convertFileToWebp(
        string $sourcePath,
        string $destinationPath,
        int $quality = 82,
        ?int $maxWidth = 1200
    ): bool {
        if (!file_exists($sourcePath) || !function_exists('imagewebp')) {
            return false;
        }

        $mime = mime_content_type($sourcePath) ?: '';
        $image = self::createImageResource($sourcePath, $mime);
        if (!$image) {
            return false;
        }

        $image = self::autoRotateByExif($image, $sourcePath, $mime);
        $image = self::resizeIfNeeded($image, $maxWidth);

        $dir = dirname($destinationPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $result = imagewebp($image, $destinationPath, $quality);
        imagedestroy($image);

        return (bool) $result;
    }

    /**
     * Create GD image resource based on mime type or file contents.
     */
    protected static function createImageResource(string $path, ?string $mime = null)
    {
        if (!$mime) {
            $mime = @mime_content_type($path) ?: '';
        }

        switch (strtolower($mime)) {
            case 'image/jpeg':
            case 'image/jpg':
                if (function_exists('imagecreatefromjpeg')) {
                    return @imagecreatefromjpeg($path);
                }
                break;
            case 'image/png':
                if (function_exists('imagecreatefrompng')) {
                    $img = @imagecreatefrompng($path);
                    if ($img) {
                        imagealphablending($img, true);
                        imagesavealpha($img, true);
                    }
                    return $img;
                }
                break;
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) {
                    return @imagecreatefromwebp($path);
                }
                break;
            case 'image/gif':
                if (function_exists('imagecreatefromgif')) {
                    return @imagecreatefromgif($path);
                }
                break;
            case 'image/bmp':
                if (function_exists('imagecreatefrombmp')) {
                    return @imagecreatefrombmp($path);
                }
                break;
        }

        // Fallback attempt using string contents
        $content = @file_get_contents($path);
        if ($content !== false && function_exists('imagecreatefromstring')) {
            return @imagecreatefromstring($content);
        }

        return null;
    }

    /**
     * Auto rotate image resource according to EXIF Orientation tags.
     */
    protected static function autoRotateByExif($image, string $path, ?string $mime = null)
    {
        if (!function_exists('exif_read_data') || !function_exists('imagerotate')) {
            return $image;
        }

        $mime = strtolower((string) $mime);
        if (!str_contains($mime, 'jpeg') && !str_contains($mime, 'jpg')) {
            return $image;
        }

        try {
            $exif = @exif_read_data($path);
            if (!empty($exif['Orientation'])) {
                switch ($exif['Orientation']) {
                    case 3:
                        $rotated = imagerotate($image, 180, 0);
                        imagedestroy($image);
                        return $rotated;
                    case 6:
                        $rotated = imagerotate($image, -90, 0);
                        imagedestroy($image);
                        return $rotated;
                    case 8:
                        $rotated = imagerotate($image, 90, 0);
                        imagedestroy($image);
                        return $rotated;
                }
            }
        } catch (\Throwable $e) {
            // Ignore any EXIF parse error
        }

        return $image;
    }

    /**
     * Resize image if its width exceeds maxWidth, preserving aspect ratio and alpha transparency.
     */
    protected static function resizeIfNeeded($image, ?int $maxWidth = 1200)
    {
        if (!$maxWidth || !function_exists('imagecreatetruecolor') || !function_exists('imagecopyresampled')) {
            return $image;
        }

        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= $maxWidth) {
            return $image;
        }

        $newWidth = $maxWidth;
        $newHeight = (int) max(1, round(($height / $width) * $maxWidth));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);

        // Fill transparent background for alpha support
        $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
        imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);

        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);

        return $resized;
    }
}
