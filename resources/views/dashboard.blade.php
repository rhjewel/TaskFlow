<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-dashboard-card label="Total Projects" :value="$totalProjects" />
        <x-dashboard-card label="Total Tasks" :value="$totalTasks" />
        <x-dashboard-card label="Pending Tasks" :value="$pendingTasks" />
        <x-dashboard-card label="In Progress" :value="$inProgressTasks" />
        <x-dashboard-card label="Completed" :value="$completedTasks" />
        <x-dashboard-card label="Overdue" :value="$overdueTasks" />
        <x-dashboard-card label="Due Today" :value="$todayDueTasks" />
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Quick Action</p>
            <a href="{{ route('tasks.create') }}" class="mt-3 inline-flex rounded-md bg-gray-950 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">New Task</a>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-950">Recent Tasks</h2>
            <div class="mt-4 space-y-3">
                @forelse ($recentTasks as $task)
                    <a href="{{ route('tasks.show', $task) }}" class="block rounded-md border border-gray-100 p-4 hover:bg-gray-50">
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-medium text-gray-950">{{ $task->title }}</p>
                            <x-status-badge :status="$task->status" />
                        </div>
                        <p class="mt-1 text-sm text-gray-500">{{ $task->project->name }}</p>
                    </a>
                @empty
                    <p class="text-sm text-gray-500">No tasks yet.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-950">Upcoming Deadlines</h2>
            <div class="mt-4 space-y-3">
                @forelse ($upcomingDeadlines as $task)
                    <a href="{{ route('tasks.show', $task) }}" class="flex items-center justify-between gap-4 rounded-md border border-gray-100 p-4 hover:bg-gray-50">
                        <div>
                            <p class="font-medium text-gray-950">{{ $task->title }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ $task->project->name }}</p>
                        </div>
                        <span class="text-sm font-medium text-gray-700">{{ $task->due_date?->format('M d, Y') }}</span>
                    </a>
                @empty
                    <p class="text-sm text-gray-500">No upcoming deadlines.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-950">Recent Activity</h2>
        <div class="mt-4 divide-y divide-gray-100">
            @forelse ($activityLogs as $log)
                <div class="py-3 text-sm">
                    <p class="font-medium text-gray-800">{{ $log->description ?? str($log->action)->replace('_', ' ')->title() }}</p>
                    <p class="mt-1 text-gray-500">{{ $log->user?->name ?? 'System' }} &middot; {{ $log->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-500">Activity will appear here as work happens.</p>
            @endforelse
        </div>
    </section>
</x-app-layout>
