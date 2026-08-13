<?php

namespace App\Models;

use App\Models\Archive;
use App\Models\Task;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;

class DetailTask extends Model implements HasMedia
{
    use InteractsWithMedia;
    
    protected $fillable = [
        'task_id', 
        'deskripsi', 
    ];  
    
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archivable');
    }
    
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('task_files')
            ->useDisk('public')
            ->singleFile();
    }

    protected static function booted(): void
    {
        Event::listen(MediaHasBeenAddedEvent::class, function (MediaHasBeenAddedEvent $event) {
            $media = $event->media;

            if (! $media->model instanceof self || $media->collection_name !== 'task_files') {
                return;
            }

            $taskName = $media->model->task?->name ?? 'Detail Task';

            $media->model->archives()->updateOrCreate(
                ['media_id' => $media->id],
                [
                    'title'     => "{$taskName} - {$media->file_name}",
                    'file_path' => $media->getPathRelativeToRoot(),
                    'file_type' => $media->extension,
                    'file_size' => $media->size,
                ]
            );
        });

        static::deleting(function (DetailTask $detailTask) {
            // 1. Hapus record Archive yang terikat
            $detailTask->archives()->delete();

            // 2. Clear media Spatie (ini memicu pembersihan file + listener AppServiceProvider)
            $detailTask->clearMediaCollection();
        });
    }
    }