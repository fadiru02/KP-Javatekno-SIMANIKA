<?php

namespace App\Models;

use App\Models\TaskSubmission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcceptTask extends Model
{
    protected $fillable = [
        'task_submission_id',
        'accepted_by',
        'status',
        'score',
        'note',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(TaskSubmission::class, 'task_submission_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by');
    }
    
}
