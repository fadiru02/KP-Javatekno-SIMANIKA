<?php

namespace App\Filament\Schemas\Components;

use Filament\Schemas\Components\Component;

class TaskInfo extends Component
{
    protected string $view = 'filament.schemas.components.task-info';

    public static function make(): static
    {
        return app(static::class);
    }
}
