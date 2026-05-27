<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">{{ $project->name }}</h1>
                <p class="mt-1 text-sm text-gray-500">Owned by {{ $project->owner->name }}</p>
            </div>
            <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="inline-flex rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">Create Task</a>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-950">Project Details</h2>
                <x-status-badge :status="$project->status" />
            </div>
            <p class="mt-4 whitespace-pre-line text-sm text-gray-600">{{ $project->description ?: 'No description yet.' }}</p>
            <div class="mt-6">
                <div class="flex justify-between text-sm text-gray-600"><span>Progress</span><span>{{ $project->progress() }}%</span></div>
                <div class="mt-2 h-3 rounded-full bg-gray-100"><div class="h-3 rounded-full bg-green-500" style="width: {{ $project->progress() }}%"></div></div>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-950">Members</h2>
                <p class="mt-3 text-sm text-gray-500">Team management is ready for the next phase.</p>
            </section>
            <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-950">Recent Activity</h2>
                <div class="mt-3 space-y-3">
                    @forelse ($project->activityLogs->take(5) as $log)
                        <p class="text-sm text-gray-600">{{ $log->description }} <span class="text-gray-400">{{ $log->created_at->diffForHumans() }}</span></p>
                    @empty
                        <p class="text-sm text-gray-500">No activity yet.</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </div>

    <section class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-950">Tasks</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <tbody class="divide-y divide-gray-100">
                    @forelse ($tasks as $task)
                        <tr>
                            <td class="py-3 pr-4"><a href="{{ route('tasks.show', $task) }}" class="font-medium text-gray-950 hover:underline">{{ $task->title }}</a></td>
                            <td class="px-4 py-3"><x-priority-badge :priority="$task->priority" /></td>
                            <td class="px-4 py-3"><x-status-badge :status="$task->status" /></td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $task->due_date?->format('M d, Y') ?? 'No due date' }}</td>
                        </tr>
                    @empty
                        <tr><td class="py-8 text-sm text-gray-500">No tasks for this project yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $tasks->links() }}</div>
    </section>
</x-app-layout>
