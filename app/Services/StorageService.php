<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StorageService
{
    public const DISK = 'public';

    public const ALLOWED_FOLDERS = ['components', 'builds', 'avatars', 'attachments'];

    /**
     * Menyimpan file upload ke Laravel Storage disk `public` (`storage/app/public/{folder}`).
     */
    public function storeUploadedFile(UploadedFile $file, string $folder = 'attachments'): string
    {
        $safeFolder = in_array($folder, self::ALLOWED_FOLDERS, true) ? $folder : 'attachments';

        return $file->store($safeFolder, self::DISK);
    }

    /**
     * Menghapus file lama dari disk `public` jika tersedia.
     */
    public function delete(?string $relativePath): bool
    {
        if (!$relativePath) {
            return false;
        }

        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if ($clean === '' || str_contains($clean, '..')) {
            return false;
        }

        if (Storage::disk(self::DISK)->exists($clean)) {
            return Storage::disk(self::DISK)->delete($clean);
        }

        return false;
    }

    public function exists(?string $relativePath): bool
    {
        if (!$relativePath) {
            return false;
        }

        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if ($clean === '' || str_contains($clean, '..')) {
            return false;
        }

        return Storage::disk(self::DISK)->exists($clean);
    }

    public function url(?string $relativePath): ?string
    {
        if (!$relativePath) {
            return null;
        }

        return asset('storage/' . ltrim($relativePath, '/'));
    }

    /**
     * Mengambil daftar file tersimpan di direktori tertentu (untuk monitoring Storage).
     *
     * @return array<int, array<string, mixed>>
     */
    public function listFiles(string $folder = ''): array
    {
        $disk = Storage::disk(self::DISK);
        $files = $folder !== '' ? $disk->files($folder) : $disk->allFiles();

        $results = [];
        foreach ($files as $path) {
            if (str_starts_with(basename($path), '.')) {
                continue;
            }
            $results[] = [
                'path'       => $path,
                'url'        => asset('storage/' . ltrim($path, '/')),
                'size_bytes' => $disk->size($path),
                'mime_type'  => $disk->mimeType($path) ?: 'application/octet-stream',
                'updated_at' => date(DATE_ATOM, $disk->lastModified($path)),
            ];
        }

        return $results;
    }
}
