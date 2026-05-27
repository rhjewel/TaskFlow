<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()
            ->where('user_id', auth()->id())
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'completed'),
            ])
            ->latest()
            ->get();

        $projectIds = $projects->pluck('id');

        return view('reports.index', [
            'totalProjects' => $projects->count(),
            'totalTasks' => Task::whereIn('project_id', $projectIds)->count(),
            'tasksByStatus' => Task::whereIn('project_id', $projectIds)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'tasksByPriority' => Task::whereIn('project_id', $projectIds)->selectRaw('priority, count(*) as total')->groupBy('priority')->pluck('total', 'priority'),
            'completedThisMonth' => Task::whereIn('project_id', $projectIds)
                ->where('status', 'completed')
                ->whereBetween('completed_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                ->count(),
            'overdueTasks' => Task::whereIn('project_id', $projectIds)
                ->whereDate('due_date', '<', Carbon::today())
                ->where('status', '!=', 'completed')
                ->count(),
            'projects' => $projects,
        ]);
    }
}
