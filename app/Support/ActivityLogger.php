<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Task;

class ActivityLogger
{
    public static function log(string $action, ?string $description = null, ?Project $project = null, ?Task $task = null): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'project_id' => $project?->id ?? $task?->project_id,
            'task_id' => $task?->id,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
