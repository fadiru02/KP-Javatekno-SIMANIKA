<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'team_id',
        'task_id',
        'aktivitas',
        'kendala',
        'next_steps',
        'tanggal',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
