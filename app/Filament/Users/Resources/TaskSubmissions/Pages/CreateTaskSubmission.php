<?php

namespace App\Filament\Users\Resources\TaskSubmissions\Pages;

use App\Filament\Users\Resources\TaskSubmissions\TaskSubmissionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTaskSubmission extends CreateRecord
{
    protected static string $resource = TaskSubmissionResource::class;
}
