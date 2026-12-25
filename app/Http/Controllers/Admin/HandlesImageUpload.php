<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUpload
{
    protected function uploadImage(?UploadedFile $file, string $folder): ?string
    {
        return $file?->store($folder, 'public');
    }

    protected function replaceImage(?UploadedFile $file, ?string $current, string $folder): ?string
    {
        if (! $file) {
            return $current;
        }

        $this->deleteImage($current);

        return $file->store($folder, 'public');
    }

    protected function deleteImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
