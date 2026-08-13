<?php

namespace App\Models;

use App\Models\DetailTask;
use App\Models\Report;
use App\Models\TaskSubmission;
use App\Models\Team;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Task extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tenggat_waktu' => 'datetime',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function details()
    {
        return $this->hasMany(DetailTask::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'task_users');
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'task_teams');
    }

    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected static function booted(): void
    {
        static::creating(function ($task) {
            $task->slug = static::generateUniqueSlug($task->name);
        });

        static::updating(function ($task) {
            if ($task->isDirty('name')) {
                $task->slug = static::generateUniqueSlug($task->name, $task->id);
            }
        });

        static::deleting(function (Task $task) {
            // Gunakan ->detailTasks()->get() agar SELALU mengembalikan Collection (meskipun kosong)
            $task->details()->get()->each(function (DetailTask $detailTask) {
                $detailTask->delete();
            });
        });
    }

    protected static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }

    public function scopeAssignedToAuthUser(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereHas('users', fn ($q2) => $q2->where('users.id', auth()->id()))
                ->orWhereHas('teams', fn ($q2) => $q2->whereIn('teams.id', auth()->user()->teams()->pluck('teams.id')));
        });
    }
}