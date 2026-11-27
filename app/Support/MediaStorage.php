<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MediaStorage
{
    /**
     * Resolve the active disk for public media uploads, falling back to 'public'
     * when S3/R2 is not configured or the Flysystem S3 adapter is not installed.
     */
    public static function diskName(): string
    {
        $configuredDefault = config('filesystems.default', 'local');
        $s3Configured = ! empty(config('filesystems.disks.s3.bucket'))
            && ! empty(config('filesystems.disks.s3.key'))
            && ! empty(config('filesystems.disks.s3.secret'));

        if ($configuredDefault === 's3'
            && $s3Configured
            && class_exists(\League\Flysystem\AwsS3V3\AwsS3V3Adapter::class)
        ) {
            return 's3';
        }

        return 'public';
    }

    /**
     * Store an uploaded file on the active media disk without crashing on read-only errors.
     */
    public static function storePublic(UploadedFile $file, string $directory): ?string
    {
        $disk = self::diskName();

        try {
            $options = $disk === 's3'
                ? ['disk' => $disk, 'visibility' => 'public']
                : ['disk' => $disk];
            $path = $file->store($directory, $options);

            return $path ?: null;
        } catch (Throwable $e) {
            Log::warning('Failed to store uploaded media file.', [
                'disk' => $disk,
                'directory' => $directory,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Delete a stored file from the active media disk if it exists.
     */
    public static function delete(?string $path): void
    {
        if (empty($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $disk = self::diskName();

        try {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        } catch (Throwable $e) {
            Log::warning('Failed to delete media file.', [
                'disk' => $disk,
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Resolve a browser-accessible URL for a stored media path.
     */
    public static function url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $disk = self::diskName();
        $cleanPath = ltrim($path, '/');

        if ($disk === 's3') {
            try {
                return Storage::disk('s3')->url($cleanPath);
            } catch (Throwable $e) {
                Log::warning('Failed to resolve S3 media URL.', [
                    'path' => $cleanPath,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return asset('storage/' . $cleanPath);
    }
}
