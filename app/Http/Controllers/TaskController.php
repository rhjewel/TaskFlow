<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $projects = $this->accessibleProjects()->orderBy('name')->get();
        $projectIds = $projects->pluck('id');

        $tasks = Task::query()
            ->with(['project', 'assignee'])
            ->whereIn('project_id', $projectIds)
            ->when(request('search'), fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->when(request('project_id'), fn ($query, $projectId) => $query->where('project_id', $projectId))
            ->when(request('status'), fn ($query, $status) => $query->where('status', $status))
            ->when(request('priority'), fn ($query, $priority) => $query->where('priority', $priority))
            ->when(request('assigned_to'), fn ($query, $userId) => $query->where('assigned_to', $userId))
            ->when(request('due_date'), fn ($query, $date) => $query->whereDate('due_date', $date))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $users = User::whereKey(auth()->id())->get();

        return view('tasks.index', compact('tasks', 'projects', 'users'));
    }

    public function create(): View
    {
        return view('tasks.create', [
            'task' => new Task(['status' => 'pending', 'priority' => 'medium']),
            'projects' => $this->accessibleProjects()->orderBy('name')->get(),
            'users' => User::whereKey(auth()->id())->get(),
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $project = Project::findOrFail($request->integer('project_id'));
        $this->authorizeProject($project);

        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['slug'] = $this->uniqueSlug($data['title'], $project->id);
        $data['completed_at'] = $data['status'] === 'completed' ? now() : null;

        $task = Task::create($data);

        ActivityLogger::log('task_created', "Created task {$task->title}.", $project, $task);

        if ($task->status === 'completed') {
            ActivityLogger::log('task_completed', "Completed task {$task->title}.", $project, $task);
        }

        return redirect()->route('tasks.show', $task)->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        $this->authorizeTask($task);

        $task->load([
            'project',
            'creator',
            'assignee',
            'comments.user',
            'attachments.user',
            'activityLogs.user',
        ]);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorizeTask($task);

        return view('tasks.edit', [
            'task' => $task,
            'projects' => $this->accessibleProjects()->orderBy('name')->get(),
            'users' => User::whereKey(auth()->id())->get(),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $project = Project::findOrFail($request->integer('project_id'));
        $this->authorizeProject($project);

        $data = $request->validated();

        if ($task->title !== $data['title'] || $task->project_id !== (int) $data['project_id']) {
            $data['slug'] = $this->uniqueSlug($data['title'], (int) $data['project_id'], $task->id);
        }

        $wasCompleted = $task->status === 'completed';
        $data['completed_at'] = $data['status'] === 'completed' ? ($task->completed_at ?? now()) : null;

        $task->update($data);

        ActivityLogger::log('task_updated', "Updated task {$task->title}.", $task->project, $task);

        if (! $wasCompleted && $task->status === 'completed') {
            ActivityLogger::log('task_completed', "Completed task {$task->title}.", $task->project, $task);
        }

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        ActivityLogger::log('task_updated', "Deleted task {$task->title}.", $task->project, $task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    private function accessibleProjects()
    {
        return Project::query()
            ->where('user_id', auth()->id())
            ->orWhereHas('members', fn ($query) => $query->whereKey(auth()->id()));
    }

    private function authorizeProject(Project $project): void
    {
        $allowed = $project->user_id === auth()->id() || $project->members()->whereKey(auth()->id())->exists();

        abort_unless($allowed, 403);
    }

    private function authorizeTask(Task $task): void
    {
        $task->loadMissing('project');
        $this->authorizeProject($task->project);
    }

    private function uniqueSlug(string $title, int $projectId, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'task';
        $slug = $baseSlug;
        $counter = 2;

        while (Task::where('project_id', $projectId)->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
