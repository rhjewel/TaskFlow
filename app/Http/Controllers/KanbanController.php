<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Support\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KanbanController extends Controller
{
    public function index(): View
    {
        $projectIds = $this->accessibleProjectIds();

        $tasks = Task::with(['project', 'assignee'])
            ->whereIn('project_id', $projectIds)
            ->orderBy('due_date')
            ->latest()
            ->get()
            ->groupBy('status');

        return view('kanban.index', [
            'tasksByStatus' => $tasks,
            'statuses' => [
                'pending' => 'Pending',
                'in_progress' => 'In Progress',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
            ],
        ]);
    }

    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed,cancelled'],
        ]);

        $task->update([
            'status' => $data['status'],
            'completed_at' => $data['status'] === 'completed' ? ($task->completed_at ?? now()) : null,
        ]);

        ActivityLogger::log('task_updated', "Moved task {$task->title} to {$data['status']}.", $task->project, $task);

        return response()->json(['message' => 'Task status updated.']);
    }

    private function accessibleProjectIds()
    {
        return Project::query()
            ->where('user_id', auth()->id())
            ->orWhereHas('members', fn ($query) => $query->whereKey(auth()->id()))
            ->pluck('id');
    }

    private function authorizeTask(Task $task): void
    {
        $task->loadMissing('project');
        $allowed = $task->project->user_id === auth()->id() || $task->project->members()->whereKey(auth()->id())->exists();

        abort_unless($allowed, 403);
    }
}
