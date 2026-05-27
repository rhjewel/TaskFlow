<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Task;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $projectIds = $user->projects()->pluck('id');

        return view('dashboard', [
            'totalProjects' => $user->projects()->count(),
            'totalTasks' => Task::whereIn('project_id', $projectIds)->count(),
            'pendingTasks' => Task::whereIn('project_id', $projectIds)->where('status', 'pending')->count(),
            'inProgressTasks' => Task::whereIn('project_id', $projectIds)->where('status', 'in_progress')->count(),
            'completedTasks' => Task::whereIn('project_id', $projectIds)->where('status', 'completed')->count(),
            'overdueTasks' => Task::whereIn('project_id', $projectIds)
                ->whereDate('due_date', '<', Carbon::today())
                ->where('status', '!=', 'completed')
                ->count(),
            'todayDueTasks' => Task::whereIn('project_id', $projectIds)->whereDate('due_date', Carbon::today())->count(),
            'recentTasks' => Task::with(['project', 'assignee'])->whereIn('project_id', $projectIds)->latest()->limit(6)->get(),
            'upcomingDeadlines' => Task::with('project')
                ->whereIn('project_id', $projectIds)
                ->whereNotNull('due_date')
                ->whereDate('due_date', '>=', Carbon::today())
                ->where('status', '!=', 'completed')
                ->orderBy('due_date')
                ->limit(6)
                ->get(),
            'activityLogs' => ActivityLog::with(['user', 'project', 'task'])
                ->whereIn('project_id', $projectIds)
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
