<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class FileStorage
{
    // Atribut privat sesuai class diagram
    private string $disk = 'local';

    // Mengunggah file dengan nama unik untuk mencegah duplikasi
    public function upload(UploadedFile $file, string $folder): string
    {
        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($folder, $fileName, $this->disk);
    }

    // Validasi format (PDF/JPG) dan ukuran file
    public function validateFile(UploadedFile $file): bool
    {
        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $extension = strtolower($file->getClientOriginalExtension());
        
        return in_array($extension, $allowedExtensions) && $file->getSize() <= 2048 * 1024;
    }

    // Menghapus file lama dan mengganti dengan yang baru
    public function replace(string $oldPath, UploadedFile $newFile, string $folder): string
    {
        $this->delete($oldPath);
        return $this->upload($newFile, $folder);
    }

    // Menghapus file fisik dari direktori server
    public function delete(?string $path): bool
    {
        if ($path && Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->delete($path);
        }
        return false;
    }

    // Logika mengamankan akses file agar tidak bisa dibuka publik secara ilegal
    private function secureAccess(string $path): bool
    {
        return auth()->check() && Storage::disk($this->disk)->exists($path);
    }
}