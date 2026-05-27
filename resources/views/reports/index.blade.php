<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-semibold text-gray-900">Reports</h1></x-slot>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-dashboard-card label="Total Projects" :value="$totalProjects" />
        <x-dashboard-card label="Total Tasks" :value="$totalTasks" />
        <x-dashboard-card label="Completed This Month" :value="$completedThisMonth" />
        <x-dashboard-card label="Overdue Tasks" :value="$overdueTasks" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-950">Tasks by Status</h2>
            <div class="mt-4 space-y-3">
                @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $status => $label)
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-600">{{ $label }}</span>
                        <span class="font-semibold text-gray-950">{{ $tasksByStatus[$status] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-950">Tasks by Priority</h2>
            <div class="mt-4 space-y-3">
                @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $priority => $label)
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                        <span class="text-sm text-gray-600">{{ $label }}</span>
                        <span class="font-semibold text-gray-950">{{ $tasksByPriority[$priority] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="mt-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-950">Project Progress</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <tbody class="divide-y divide-gray-100">
                    @forelse ($projects as $project)
                        <tr>
                            <td class="py-3 pr-4 font-medium text-gray-950">{{ $project->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $project->completed_tasks_count }}/{{ $project->tasks_count }} tasks</td>
                            <td class="px-4 py-3">
                                <div class="h-2 w-48 rounded-full bg-gray-100"><div class="h-2 rounded-full bg-green-500" style="width: {{ $project->progress() }}%"></div></div>
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-700">{{ $project->progress() }}%</td>
                        </tr>
                    @empty
                        <tr><td class="py-8 text-sm text-gray-500">No project data yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
