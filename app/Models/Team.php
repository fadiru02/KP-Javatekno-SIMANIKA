<?php

namespace App\Models;

use App\Observers\TeamObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(TeamObserver::class)]
class Team extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];
    public function members()
    {
        return $this->belongsToMany(User::class, 'members', 'team_id', 'user_id');
    }
    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'task_teams', 'team_id', 'task_id');
    }
    public function taskSubmissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }
}
