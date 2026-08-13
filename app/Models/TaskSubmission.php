<?php

namespace App\Models;

use App\Models\AcceptTask;
use App\Models\Archive;
use App\Models\Task;
use App\Models\Team;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;
use Illuminate\Support\Facades\Event;

class TaskSubmission extends Model implements HasMedia
{
    use InteractsWithMedia;
    
    protected $guarded = ['id'];

    protected $with = [
        'task',
        'user',
        'team',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function acceptTask()
    {
        return $this->hasOne(AcceptTask::class, 'task_submission_id');
    }

    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archivable');
    }

    protected static function booted(): void
    {
        Event::listen(MediaHasBeenAddedEvent::class, function (MediaHasBeenAddedEvent $event) {
            $media = $event->media;

            if (! $media->model instanceof self || $media->collection_name !== 'submission_files') {
                return;
            }

            $media->model->archives()->updateOrCreate(
                ['media_id' => $media->id],
                [
                    'title'     => $media->file_name,
                    'file_path' => $media->getPathRelativeToRoot(),
                    'file_type' => $media->extension,
                    'file_size' => $media->size,
                ]
            );
        });
    
        static::deleting(function (TaskSubmission $submission) {
            // Hapus record archive tanpa memicu event deleting di Archive lagi (mencegah loop)
            $submission->archives()->delete();

            // Bersihkan media Spatie
            $submission->clearMediaCollection();
        });

    }

    public function getIsLateAttribute(): bool
    {
        if (! $this->submitted_at || ! $this->task?->tenggat_waktu) {
            return false;
        }

        return $this->submitted_at->isAfter($this->task->tenggat_waktu);
    }

    public function getSubmissionStatusAttribute(): string
    {
        if (! $this->submitted_at || ! $this->task?->tenggat_waktu) {
            return '-';
        }

        return $this->is_late
            ? 'Terlambat'
            : 'Tepat Waktu';
    }

    public function getLateDurationAttribute(): ?string
    {
        if (! $this->is_late) {
            return null;
        }

        return $this->submitted_at->diffForHumans(
            $this->task->tenggat_waktu,
            [
                'parts' => 2,
                'join' => true,
                'syntax' => CarbonInterface::DIFF_RELATIVE_TO_OTHER,
            ]
        );
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('submission_files')
            ->useDisk('public')
            ->singleFile();
    }

}