<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUpload
{
    protected function uploadImage(?UploadedFile $file, string $folder): ?string
    {
        return $file?->store($folder, config('filesystems.upload'));
    }

    protected function replaceImage(?UploadedFile $file, ?string $current, string $folder): ?string
    {
        if (! $file) {
            return $current;
        }

        $this->deleteImage($current);

        return $file->store($folder, config('filesystems.upload'));
    }

    protected function deleteImage(?string $path): void
    {
        $disk = Storage::disk(config('filesystems.upload'));

        if ($path && ! str_starts_with($path, 'images/') && $disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
