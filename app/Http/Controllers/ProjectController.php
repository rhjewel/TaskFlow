<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()
            ->where('user_id', auth()->id())
            ->when(request('search'), fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'completed'),
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('projects.create', ['project' => new Project()]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $project = Project::create([
            ...$request->validated(),
            'user_id' => auth()->id(),
            'slug' => $this->uniqueSlug($request->string('name')->toString()),
        ]);

        ActivityLogger::log('project_created', "Created project {$project->name}.", $project);

        return redirect()->route('projects.show', $project)->with('success', 'Project created successfully.');
    }

    public function show(Project $project): View
    {
        $this->authorizeProject($project);

        $project->load(['owner', 'members', 'activityLogs.user'])->loadCount([
            'tasks',
            'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'completed'),
        ]);

        $tasks = $project->tasks()->with('assignee')->latest()->paginate(10);

        return view('projects.show', compact('project', 'tasks'));
    }

    public function edit(Project $project): View
    {
        $this->authorizeProject($project, ownerOnly: true);

        return view('projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorizeProject($project, ownerOnly: true);

        $data = $request->validated();

        if ($project->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $project->id);
        }

        $project->update($data);

        ActivityLogger::log('project_updated', "Updated project {$project->name}.", $project);

        return redirect()->route('projects.show', $project)->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->authorizeProject($project, ownerOnly: true);

        ActivityLogger::log('project_deleted', "Deleted project {$project->name}.", $project);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }

    private function authorizeProject(Project $project, bool $ownerOnly = false): void
    {
        $allowed = $project->user_id === auth()->id();

        if (! $ownerOnly) {
            $allowed = $allowed || $project->members()->whereKey(auth()->id())->exists();
        }

        abort_unless($allowed, 403);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'project';
        $slug = $baseSlug;
        $counter = 2;

        while (Project::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
