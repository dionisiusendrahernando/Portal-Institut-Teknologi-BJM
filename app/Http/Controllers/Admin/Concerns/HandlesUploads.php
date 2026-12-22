<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesUploads
{
    protected function storeUpload(?UploadedFile $file, string $directory, ?string $previousPath = null): ?string
    {
        if ($file === null) {
            return $previousPath;
        }

        $disk = config('filesystems.default');
        $path = $file->store($directory, $disk);

        if ($previousPath !== null) {
            Storage::disk($disk)->delete($previousPath);
        }

        return $path;
    }

    protected function deleteUpload(?string $path): void
    {
        if ($path !== null) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }

    /** @return list<string> */
    protected function csvToList(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }
}
