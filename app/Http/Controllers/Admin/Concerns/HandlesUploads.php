<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesUploads
{
    /** SVG is deliberately not accepted: it can carry scripts. */
    protected function imageRules(): array
    {
        return ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
    }

    protected function storeImage(UploadedFile $file, string $folder): string
    {
        return '/storage/'.$file->store($folder, 'public');
    }

    /** Removes an uploaded file. Bundled assets are left alone. */
    protected function removeImage(?string $path): void
    {
        if ($path && str_starts_with($path, '/storage/')) {
            Storage::disk('public')->delete(substr($path, strlen('/storage/')));
        }
    }
}
