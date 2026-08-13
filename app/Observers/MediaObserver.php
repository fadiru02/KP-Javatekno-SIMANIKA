<?php

namespace App\Observers;

use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaObserver
{
    public function deleted(Media $media): void
    {
        $disk = $media->disk ?? 'public';

        // Hapus seluruh direktori/folder dengan nama ID media tersebut
        if (Storage::disk($disk)->exists($media->id)) {
            Storage::disk($disk)->deleteDirectory($media->id);
        }
    }
}
