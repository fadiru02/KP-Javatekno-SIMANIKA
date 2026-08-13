<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Archive extends Model
{
    protected $guarded = ['id'];

    public function archivable(): MorphTo
    {
        return $this->morphTo();
    }

    public function media()
    {
        return $this->belongsTo(\Spatie\MediaLibrary\MediaCollections\Models\Media::class, 'media_id');
    }

    protected static function booted(): void
    {
        static::deleting(function (Archive $archive) {
            // 1. Jika Archive terikat ke model lain (TaskSubmission/DetailTask)
            if ($archive->archivable) {
                // Hapus model pemiliknya. 
                // Ini otomatis memicu Spatie untuk hapus media + memicu AppServiceProvider hapus folder.
                $archive->archivable->delete();
            } 
            // 2. Jika Archive punya media_id langsung tetapi tidak ada archivable
            elseif ($archive->media_id) {
                $archive->media()?->delete();
            }

            // 3. Fallback untuk file lokal tanpa Spatie
            if ($archive->file_path && Storage::disk('public')->exists($archive->file_path)) {
                Storage::disk('public')->delete($archive->file_path);
            }
        });
    }
}
