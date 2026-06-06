<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class FileStorage
{
    private string $disk = 'local';

    public function upload(UploadedFile $file, string $folder): string
    {
        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($folder, $fileName, $this->disk);
    }

    public function validateFile(UploadedFile $file): bool
    {
        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png'];
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = strtolower($file->getMimeType());
        return in_array($extension, $allowedExtensions)
            && in_array($mime, $allowedMimes)
            && $file->getSize() <= 2048 * 1024;
    }

    public function replace(string $oldPath, UploadedFile $newFile, string $folder): string
    {
        $this->delete($oldPath);
        return $this->upload($newFile, $folder);
    }

    public function delete(?string $path): bool
    {
        if ($path && Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->delete($path);
        }
        return false;
    }

    private function secureAccess(string $path): bool
    {
        return auth()->check() && Storage::disk($this->disk)->exists($path);
    }

    public function sanitizeTempPath(string $path): string
    {
        $path = basename($path);
        if (!preg_match('/^[a-zA-Z0-9_.\-]+$/', $path)) {
            abort(404);
        }
        return 'temp/' . $path;
    }

    public function resolveSafeTempPath(string $relativePath): string
    {
        $storageRoot = Storage::disk($this->disk)->path('');
        $fullPath = Storage::disk($this->disk)->path($relativePath);
        $fullPath = realpath($fullPath);

        $storageRoot = realpath($storageRoot);
        if ($fullPath === false || $storageRoot === false) {
            abort(404);
        }
        if (!str_starts_with($fullPath, $storageRoot)) {
            abort(404);
        }
        if (!str_starts_with($relativePath, 'temp/')) {
            abort(404);
        }
        if (!file_exists($fullPath)) {
            abort(404);
        }
        return $fullPath;
    }
}
