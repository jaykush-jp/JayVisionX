<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ImageUploader
{
    /** Raster mime types we re-encode to WebP. Everything else is stored untouched. */
    private const CONVERTIBLE = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/bmp', 'image/x-ms-bmp'];

    /**
     * Store an uploaded image on the public disk, converting raster photos to
     * WebP (smaller files => faster pages). SVG, GIF, already-WebP, video, or
     * anything that can't be converted is stored unchanged, so callers keep the
     * same "returns a public-disk path" contract and nothing breaks when GD or
     * the WebP codec is unavailable.
     *
     * @return string Path relative to the public disk, e.g. "blogs/ab12...webp".
     */
    public static function store(UploadedFile $file, string $dir, int $quality = 82, int $maxWidth = 1920): string
    {
        if (! self::canConvert($file)) {
            return $file->store($dir, 'public');
        }

        try {
            $manager = new ImageManager(new Driver());
            $image = $manager->decodePath($file->getRealPath());

            // Cap oversized uploads; never upscale a smaller image.
            if ($image->width() > $maxWidth) {
                $image->scaleDown(width: $maxWidth);
            }

            $encoded = $image->encode(new WebpEncoder(quality: $quality));

            $path = trim($dir, '/') . '/' . Str::random(40) . '.webp';
            Storage::disk('public')->put($path, (string) $encoded);

            return $path;
        } catch (\Throwable $e) {
            // Corrupt file, memory pressure, missing codec: keep the original.
            report($e);

            return $file->store($dir, 'public');
        }
    }

    private static function canConvert(UploadedFile $file): bool
    {
        if (! \extension_loaded('gd') || ! \function_exists('imagewebp')) {
            return false;
        }

        return \in_array((string) $file->getMimeType(), self::CONVERTIBLE, true);
    }
}
